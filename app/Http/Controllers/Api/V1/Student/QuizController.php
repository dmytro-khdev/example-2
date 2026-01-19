<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Exceptions\ContentNotPurchasedException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Student\Quiz\QuizResource;
use App\Services\Api\V1\Student\QuizService;

class QuizController extends Controller
{
    public function __construct(private readonly QuizService $quizService)
    {
    }


    /**
     * @OA\Get(
     *      path="/quizzes/{id}",
     *      operationId="clientShowQuiz",
     *      tags={"Quizzes"},
     *      summary="Show quiz",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     *      @OA\Parameter(name="Accept-Language", in="header", required=false, ),
     * )
     * @throws ContentNotPurchasedException
     */
    public function show(int $id): QuizResource
    {
        return new QuizResource($this->quizService->show($id));
    }
}
