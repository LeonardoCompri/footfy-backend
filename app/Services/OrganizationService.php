<?php

namespace App\Services;

use App\Models\Organization;
use App\Repositories\OrganizationRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrganizationService
{
    public function __construct(
        private readonly OrganizationRepository $repository,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(): Collection
    {
        return $this->repository->index();
    }

    public function store(array $data): Organization
    {
        return DB::transaction(function () use ($data) {
            $organization = $this->repository->store($data);
            $this->auditLogger->record('organization.created', $organization, new: $organization->auditAttributes());

            return $organization;
        });
    }

    public function show(string $id): Organization
    {
        $organization = $this->repository->show($id);

        if (! $organization) {
            throw ValidationException::withMessages(['message' => 'Organização não encontrada!']);
        }

        return $organization;
    }

    public function update(array $data, string $id): Organization
    {
        $organization = $this->show($id);

        $organization->fill($data);

        DB::transaction(function () use ($organization) {
            $changes = $organization->auditChanges();
            $this->repository->update($organization);

            if ($changes['new'] !== []) {
                $this->auditLogger->record('organization.updated', $organization, $changes['old'], $changes['new']);
            }
        });

        return $organization;
    }
}
