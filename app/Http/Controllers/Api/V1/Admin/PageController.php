<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Page\PageRequest;
use App\Http\Resources\Admin\Page\PageCollection;
use App\Http\Resources\Admin\Page\PageResource;
use App\Services\Api\V1\Admin\PageService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function __construct(private readonly PageService $pageService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/pages",
     *      operationId="adminShowPages",
     *      tags={"Admin Pages"},
     *      summary="Show pages",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): PageCollection
    {
        return new PageCollection($this->pageService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/pages/{id}",
     *      operationId="adminShowPage",
     *      tags={"Admin Pages"},
     *      summary="Show page",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): PageResource
    {
        return new PageResource($this->pageService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/pages",
     *      operationId="adminStorePage",
     *      tags={"Admin Pages"},
     *      summary="Store new page",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/PageRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(PageRequest $request): PageResource
    {
        return new PageResource($this->pageService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/pages/{id}",
     *      operationId="adminUpdatePage",
     *      tags={"Admin Pages"},
     *      summary="Update page",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/PageRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(PageRequest $request, int $id): PageResource
    {
        return new PageResource($this->pageService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/pages/{id}",
     *      operationId="adminDeletePage",
     *      tags={"Admin Pages"},
     *      summary="Delete existing page",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->pageService->destroy($id);

        return response()->noContent();
    }
}
