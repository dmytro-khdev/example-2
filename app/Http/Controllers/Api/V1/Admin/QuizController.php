<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Quiz\QuizRequest;
use App\Http\Resources\Admin\Quiz\QuizCollection;
use App\Http\Resources\Admin\Quiz\QuizResource;
use App\Services\Api\V1\Admin\QuizService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QuizController extends Controller
{
    public function __construct(private readonly QuizService $lessonService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/quizzes",
     *      operationId="adminShowQuizzes",
     *      tags={"Admin Quizzes"},
     *      summary="Show quizzes",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): QuizCollection
    {
        return new QuizCollection($this->lessonService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/quizzes/{id}",
     *      operationId="adminShowQuiz",
     *      tags={"Admin Quizzes"},
     *      summary="Show lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): QuizResource
    {
        return new QuizResource($this->lessonService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/quizzes",
     *      operationId="adminStoreQuiz",
     *      tags={"Admin Quizzes"},
     *      summary="Store new lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/QuizRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(QuizRequest $request): QuizResource
    {
        return new QuizResource($this->lessonService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/quizzes/{id}",
     *      operationId="adminUpdateQuiz",
     *      tags={"Admin Quizzes"},
     *      summary="Update lesson",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/QuizRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(QuizRequest $request, int $id): QuizResource
    {
        return new QuizResource($this->lessonService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/quizzes/{id}",
     *      operationId="adminDeleteQuiz",
     *      tags={"Admin Quizzes"},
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
