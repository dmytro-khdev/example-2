<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\QuizAnswer\QuizAnswerRequest;
use App\Http\Resources\Admin\QuizAnswer\QuizAnswerCollection;
use App\Http\Resources\Admin\QuizAnswer\QuizAnswerResource;
use App\Services\Api\V1\Admin\QuizAnswerService;
use Illuminate\Http\Response;

class QuizAnswerController extends Controller
{
    public function __construct(private readonly QuizAnswerService $quizAnswerService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/quiz-answers",
     *      operationId="showQuizAnswers",
     *      tags={"QuizAnswers"},
     *      summary="Show quizAnswers",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(): QuizAnswerCollection
    {
        return new QuizAnswerCollection($this->quizAnswerService->getAll());
    }

    /**
     * @OA\Get(
     *      path="/admin/quiz-answers/{id}",
     *      operationId="showQuizAnswer",
     *      tags={"QuizAnswers"},
     *      summary="Show quizAnswer",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): QuizAnswerResource
    {
        return new QuizAnswerResource($this->quizAnswerService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/quiz-answers",
     *      operationId="storeQuizAnswer",
     *      tags={"QuizAnswers"},
     *      summary="Store new quizAnswer",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/QuizAnswerRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(QuizAnswerRequest $request): QuizAnswerResource
    {
        return new QuizAnswerResource($this->quizAnswerService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/quiz-answers/{id}",
     *      operationId="updateQuizAnswer",
     *      tags={"QuizAnswers"},
     *      summary="Update quizAnswer",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/QuizAnswerRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(QuizAnswerRequest $request, int $id): QuizAnswerResource
    {
        return new QuizAnswerResource($this->quizAnswerService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/quiz-answers/{id}",
     *      operationId="deleteQuizAnswer",
     *      tags={"QuizAnswers"},
     *      summary="Delete existing quizAnswer",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->quizAnswerService->destroy($id);

        return response()->noContent();
    }
}
