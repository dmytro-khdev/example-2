<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\BlogPost\BlogPostRequest;
use App\Http\Resources\Admin\BlogPost\BlogPostCollection;
use App\Http\Resources\Admin\BlogPost\BlogPostResource;
use App\Services\Api\V1\Admin\BlogPostService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BlogPostController extends Controller
{
    public function __construct(private readonly BlogPostService $blogPostService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/blog-posts",
     *      operationId="adminShowBlogPosts",
     *      tags={"Admin BlogPosts"},
     *      summary="Show blog-posts",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Parameter(name="name", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): BlogPostCollection
    {
        return new BlogPostCollection($this->blogPostService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/blog-posts/{id}",
     *      operationId="adminShowBlogPost",
     *      tags={"Admin BlogPosts"},
     *      summary="Show blogPost",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): BlogPostResource
    {
        return new BlogPostResource($this->blogPostService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/blog-posts",
     *      operationId="adminStoreBlogPost",
     *      tags={"Admin BlogPosts"},
     *      summary="Store new blogPost",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/BlogPostRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(BlogPostRequest $request): BlogPostResource
    {
        return new BlogPostResource($this->blogPostService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/blog-posts/{id}",
     *      operationId="adminUpdateBlogPost",
     *      tags={"Admin BlogPosts"},
     *      summary="Update blogPost",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/BlogPostRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(BlogPostRequest $request, int $id): BlogPostResource
    {
        return new BlogPostResource($this->blogPostService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/blog-posts/{id}",
     *      operationId="adminDeleteBlogPost",
     *      tags={"Admin BlogPosts"},
     *      summary="Delete existing blogPost",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->blogPostService->destroy($id);

        return response()->noContent();
    }
}
