<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Requests\V1\Admin\Question\QuestionDeleteRequest;
use App\Http\Requests\V1\Admin\Question\QuestionRequest;
use App\Services\Api\V1\Admin\QuestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class QuestionController extends Controller
{
    public function __construct(private readonly QuestionService $questionService)
    {
    }

    /**
     * @OA\Post(
     *      path="/admin/questions",
     *      operationId="adminStoreQuizQuestion",
     *      tags={"Admin QuizQuestions"},
     *      summary="Store new Question",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  oneOf={ @OA\Schema(ref="#/components/schemas/CorrectChoiceRequest"), @OA\Schema(ref="#/components/schemas/EntryTextRequest")}
     *              )
     *          )
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(QuestionRequest $request): JsonResponse
    {
        return \response()->json([
            'data' => $this->questionService->store($request->validated())
        ],
            ResponseAlias::HTTP_CREATED);
    }

    /**
     * @OA\Put(
     *      path="/admin/questions/{id}",
     *      operationId="adminUpdateQuizQuestion",
     *      tags={"Admin QuizQuestions"},
     *      summary="Update Question",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                  oneOf={ @OA\Schema(ref="#/components/schemas/CorrectChoiceRequest"), @OA\Schema(ref="#/components/schemas/EntryTextRequest")}
     *             )
     *         )
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(QuestionRequest $request, int $id): JsonResponse
    {
        return \response()->json(['data' => $this->questionService->update($request->validated(), $id)]);
    }

    /**
     * @OA\Delete(
     *      path="/admin/questions/{id}",
     *      operationId="adminDeleteQuizQuestion",
     *      tags={"Admin QuizQuestions"},
     *      summary="Delete existing Question",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *           @OA\JsonContent(ref="#/components/schemas/QuestionDeleteRequest")
     *       ),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(QuestionDeleteRequest $request, int $id): Response
    {
        $this->questionService->destroy($request->validated(), $id);

        return response()->noContent();
    }
}
