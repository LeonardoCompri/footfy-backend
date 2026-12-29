<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganizationStoreRequest;
use App\Http\Requests\OrganizationUpdateRequest;
use App\Http\Resources\OrganizationResource;
use App\Services\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrganizationController extends Controller
{
    public function __construct(private readonly OrganizationService $service) {}

    public function index(): JsonResponse
    {
        try {
            $response = $this->service->index();

            return response()->json(['data' => OrganizationResource::collection($response)]);
        } catch (Throwable $th) {
            log_error($th);

            return response()->json([
                'message' => 'Houve um erro no servidor, tente novamente!',
            ], 500);
        }
    }

    public function store(OrganizationStoreRequest $request): JsonResponse
    {
        try {
            $response = $this->service->store($request->validated());

            return response()->json(['data' => new OrganizationResource($response)], 201);
        } catch (ValidationException $ex) {
            return response()->json(['message' => $ex->getMessage()], 422);
        } catch (Throwable $th) {
            log_error($th);

            return response()->json([
                'message' => 'Houve um erro no servidor, tente novamente!',
            ], 500);
        }
    }

    public function update(OrganizationUpdateRequest $request, string $id): JsonResponse
    {
        try {
            $response = $this->service->update($request->validated(), $id);

            return response()->json(['data' => new OrganizationResource($response)]);
        } catch (ValidationException $ex) {
            return response()->json(['message' => $ex->getMessage()], 422);
        } catch (Throwable $th) {
            log_error($th);

            return response()->json([
                'message' => 'Houve um erro no servidor, tente novamente!',
            ], 500);
        }
    }
}
