<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Requests\V1\Admin\Content\ContentDeleteRequest;
use App\Http\Requests\V1\Admin\Content\ContentRequest;
use App\Services\Api\V1\Admin\ContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class ContentController extends Controller
{
    public function __construct(private readonly ContentService $contentService)
    {
    }

    /**
     * @OA\Post(
     *      path="/admin/contents",
     *      operationId="adminStoreLessonContent",
     *      tags={"Admin LessonContents"},
     *      summary="Store new lessonContent",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  oneOf={ @OA\Schema(ref="#/components/schemas/TextRequest"), @OA\Schema(ref="#/components/schemas/VideoRequest")}
     *              )
     *          )
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(ContentRequest $request): JsonResponse
    {
        return \response()->json([
            'data' => $this->contentService->store($request->validated())
        ],
            ResponseAlias::HTTP_CREATED);
    }

    /**
     * @OA\Put(
     *      path="/admin/contents/{id}",
     *      operationId="adminUpdateLessonContent",
     *      tags={"Admin LessonContents"},
     *      summary="Update lessonContent",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 oneOf={ @OA\Schema(ref="#/components/schemas/TextRequest"), @OA\Schema(ref="#/components/schemas/VideoRequest")}
     *             )
     *         )
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(ContentRequest $request, int $id): JsonResponse
    {
        return \response()->json(['data' => $this->contentService->update($request->validated(), $id)]);
    }

    /**
     * @OA\Delete(
     *      path="/admin/contents/{id}",
     *      operationId="adminDeleteLessonContent",
     *      tags={"Admin LessonContents"},
     *      summary="Delete existing lessonContent",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *           @OA\JsonContent(ref="#/components/schemas/ContentDeleteRequest")
     *       ),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(ContentDeleteRequest $request, int $id): Response
    {
        $this->contentService->destroy($request->validated(), $id);

        return response()->noContent();
    }
}
