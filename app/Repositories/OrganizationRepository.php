<?php

namespace App\Repositories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;

class OrganizationRepository
{
    public function index(): Collection
    {
        return Organization::query()->withCount('championships')->orderBy('name')->orderBy('id')->get();
    }

    public function store(array $data): Organization
    {
        return Organization::create($data);
    }

    public function show(string $id): ?Organization
    {
        return Organization::find($id);
    }

    public function update(Organization $organization): bool
    {
        return $organization->save();
    }
}
