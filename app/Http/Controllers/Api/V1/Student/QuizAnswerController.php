<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\QuizAnswer\QuizAnswerRequest;
use App\Services\Api\V1\Student\QuizAnswerService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class QuizAnswerController extends Controller
{
    public function __construct(private readonly QuizAnswerService $quizAnswerService)
    {
    }

    /**
     * @OA\Post(
     *      path="/quiz-answers",
     *      operationId="storeQuizAnswer",
     *      tags={"Quiz Answers"},
     *      summary="Store new quiz answer",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/QuizAnswerRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(QuizAnswerRequest $quizAnswerRequest): JsonResponse
    {
        $this->quizAnswerService->store($quizAnswerRequest->all());

        return \response()->json(
            ['Successful operation']
        , ResponseAlias::HTTP_CREATED);
    }
}
