<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Module\ModuleCollection;
use App\Http\Resources\Module\ModuleResource;
use App\Services\Api\V1\ModuleService;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function __construct(private readonly ModuleService $Moduleservice)
    {
    }

    /**
     * @OA\Get(
     *      path="/modules",
     *      operationId="clientShowModules",
     *      tags={"Modules"},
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
     *      path="/modules/{id}",
     *      operationId="clientShowCourseModule",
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
}
