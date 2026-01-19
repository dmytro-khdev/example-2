<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Role\RoleRequest;
use App\Http\Resources\Admin\Role\RoleCollection;
use App\Http\Resources\Admin\Role\RoleResource;
use App\Services\Api\V1\Admin\RoleService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RoleController extends Controller
{
    public function __construct(private readonly RoleService $roleService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/roles",
     *      operationId="adminShowRoles",
     *      tags={"Admin Roles"},
     *      summary="Show roles",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): RoleCollection
    {
        return new RoleCollection($this->roleService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/roles/{id}",
     *      operationId="adminShowRole",
     *      tags={"Admin Roles"},
     *      summary="Show role",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): RoleResource
    {
        return new RoleResource($this->roleService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/roles",
     *      operationId="adminStoreRole",
     *      tags={"Admin Roles"},
     *      summary="Store new role",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/RoleRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(RoleRequest $request): RoleResource
    {
        return new RoleResource($this->roleService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/roles/{id}",
     *      operationId="adminUpdateRole",
     *      tags={"Admin Roles"},
     *      summary="Update role",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/RoleRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(RoleRequest $request, int $id): RoleResource
    {
        return new RoleResource($this->roleService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/roles/{id}",
     *      operationId="adminDeleteRole",
     *      tags={"Admin Roles"},
     *      summary="Delete existing role",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->roleService->destroy($id);

        return response()->noContent();
    }
}
