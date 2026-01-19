<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Permission\PermissionRequest;
use App\Http\Resources\Admin\Permission\PermissionCollection;
use App\Http\Resources\Admin\Permission\PermissionResource;
use App\Services\Api\V1\Admin\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PermissionController extends Controller
{
    public function __construct(private readonly PermissionService $permissionService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/permissions",
     *      operationId="adminShowPermissions",
     *      tags={"Admin Permissions"},
     *      summary="Show permissions",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): PermissionCollection
    {
        return new PermissionCollection($this->permissionService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/permissions/{id}",
     *      operationId="adminShowPermission",
     *      tags={"Admin Permissions"},
     *      summary="Show permission",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): PermissionResource
    {
        return new PermissionResource($this->permissionService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/permissions",
     *      operationId="adminStorePermission",
     *      tags={"Admin Permissions"},
     *      summary="Store new permission",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/PermissionRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(PermissionRequest $request): PermissionResource
    {
        return new PermissionResource($this->permissionService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/permissions/{id}",
     *      operationId="adminUpdatePermission",
     *      tags={"Admin Permissions"},
     *      summary="Update permission",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/PermissionRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(PermissionRequest $request, int $id): PermissionResource
    {
        return new PermissionResource($this->permissionService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/permissions/{id}",
     *      operationId="adminDeletePermission",
     *      tags={"Admin Permissions"},
     *      summary="Delete existing permission",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->permissionService->destroy($id);

        return response()->noContent();
    }
}
