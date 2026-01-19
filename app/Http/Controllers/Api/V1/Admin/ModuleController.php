<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Module\ModuleRequest;
use App\Http\Resources\Admin\Module\ModuleCollection;
use App\Http\Resources\Admin\Module\ModuleResource;
use App\Services\Api\V1\Admin\ModuleService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ModuleController extends Controller
{
    public function __construct(private readonly ModuleService $Moduleservice)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/modules",
     *      operationId="adminShowModules",
     *      tags={"Admin Modules"},
     *      summary="Show Modules",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): ModuleCollection
    {
        return new ModuleCollection($this->Moduleservice->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/modules/{id}",
     *      operationId="adminShowCourseModule",
     *      tags={"Admin Modules"},
     *      summary="Show courseModule",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): ModuleResource
    {
        return new ModuleResource($this->Moduleservice->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/modules",
     *      operationId="adminStoreCourseModule",
     *      tags={"Admin Modules"},
     *      summary="Store new courseModule",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/ModuleRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(ModuleRequest $request): ModuleResource
    {
        return new ModuleResource($this->Moduleservice->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/modules/{id}",
     *      operationId="adminUpdateCourseModule",
     *      tags={"Admin Modules"},
     *      summary="Update courseModule",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/ModuleRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(ModuleRequest $request, int $id): ModuleResource
    {
        return new ModuleResource($this->Moduleservice->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/modules/{id}",
     *      operationId="adminDeleteCourseModule",
     *      tags={"Admin Modules"},
     *      summary="Delete existing courseModule",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->Moduleservice->destroy($id);

        return response()->noContent();
    }
}
