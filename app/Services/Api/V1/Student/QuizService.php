<?php

namespace App\Services\Api\V1\Student;

use App\Exceptions\ContentNotPurchasedException;
use App\Repositories\QuizRepository;
use App\Services\PurchaseCheckerService;

final class QuizService
{
    public function __construct(
        private readonly QuizRepository       $quizRepository,
        private readonly PurchaseCheckerService $purchaseCheckerService,
    )
    {
    }

    /**
     * @throws ContentNotPurchasedException
     */
    public function show(int $id): mixed
    {

        if (!$this->purchaseCheckerService->isQuizPurchased($id)) {
            throw new ContentNotPurchasedException();
        }

        return $this->quizRepository->getById($id);
    }
}
