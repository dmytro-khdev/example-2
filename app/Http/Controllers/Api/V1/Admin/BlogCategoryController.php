<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\BlogCategory\BlogCategoryRequest;
use App\Http\Resources\Admin\BlogCategory\BlogCategoryCollection;
use App\Http\Resources\Admin\BlogCategory\BlogCategoryResource;
use App\Services\Api\V1\Admin\BlogCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BlogCategoryController extends Controller
{
    public function __construct(private readonly BlogCategoryService $blogCategoryService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/blog-categories",
     *      operationId="adminShowBlogCategories",
     *      tags={"Admin BlogCategories"},
     *      summary="Show blog-categories",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Parameter(name="name", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): BlogCategoryCollection
    {
        return new BlogCategoryCollection($this->blogCategoryService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/blog-categories/{id}",
     *      operationId="adminShowBlogCategory",
     *      tags={"Admin BlogCategories"},
     *      summary="Show blogCategory",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): BlogCategoryResource
    {
        return new BlogCategoryResource($this->blogCategoryService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/blog-categories",
     *      operationId="adminStoreBlogCategory",
     *      tags={"Admin BlogCategories"},
     *      summary="Store new blogCategory",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/BlogCategoryRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(BlogCategoryRequest $request): BlogCategoryResource
    {
        return new BlogCategoryResource($this->blogCategoryService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/blog-categories/{id}",
     *      operationId="adminUpdateBlogCategory",
     *      tags={"Admin BlogCategories"},
     *      summary="Update blogCategory",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/BlogCategoryRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(BlogCategoryRequest $request, int $id): BlogCategoryResource
    {
        return new BlogCategoryResource($this->blogCategoryService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/blog-categories/{id}",
     *      operationId="adminDeleteBlogCategory",
     *      tags={"Admin BlogCategories"},
     *      summary="Delete existing blogCategory",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->blogCategoryService->destroy($id);

        return response()->noContent();
    }
}
