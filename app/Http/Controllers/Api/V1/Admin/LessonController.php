<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Lesson\LessonRequest;
use App\Http\Resources\Admin\Lesson\LessonCollection;
use App\Http\Resources\Admin\Lesson\LessonResource;
use App\Services\Api\V1\Admin\LessonService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LessonController extends Controller
{
    public function __construct(private readonly LessonService $lessonService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/lessons",
     *      operationId="adminShowLessons",
     *      tags={"Admin Lessons"},
     *      summary="Show lessons",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): LessonCollection
    {
        return new LessonCollection($this->lessonService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/lessons/{id}",
     *      operationId="adminShowLesson",
     *      tags={"Admin Lessons"},
     *      summary="Show lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): LessonResource
    {
        return new LessonResource($this->lessonService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/lessons",
     *      operationId="adminStoreLesson",
     *      tags={"Admin Lessons"},
     *      summary="Store new lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/LessonRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(LessonRequest $request): LessonResource
    {
        return new LessonResource($this->lessonService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/lessons/{id}",
     *      operationId="adminUpdateLesson",
     *      tags={"Admin Lessons"},
     *      summary="Update lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/LessonRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(LessonRequest $request, int $id): LessonResource
    {
        return new LessonResource($this->lessonService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/lessons/{id}",
     *      operationId="adminDeleteLesson",
     *      tags={"Admin Lessons"},
     *      summary="Delete existing lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->lessonService->destroy($id);

        return response()->noContent();
    }
}
