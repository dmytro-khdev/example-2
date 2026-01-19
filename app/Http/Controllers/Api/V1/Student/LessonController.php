<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Exceptions\ContentNotPurchasedException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Student\Lesson\LessonResource;
use App\Services\Api\V1\Student\LessonService;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function __construct(private readonly LessonService $lessonService)
    {
    }

    /**
     * @OA\Get(
     *      path="/lessons/{id}",
     *      operationId="clientShowLesson",
     *      tags={"Lessons"},
     *      summary="Show lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     * @throws ContentNotPurchasedException
     */
    public function show(int $id): LessonResource
    {
        return new LessonResource($this->lessonService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/lessons/{id}/finish",
     *      operationId="clientFinishLesson",
     *      tags={"Lessons"},
     *      summary="Finish lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/QuizAnswerRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function finishLesson(int $id): JsonResponse
    {
        return response()->json($this->lessonService->finishLesson($id));
    }
}
