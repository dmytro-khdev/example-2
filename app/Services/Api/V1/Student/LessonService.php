<?php

namespace App\Services\Api\V1\Student;

use App\Exceptions\ContentNotPurchasedException;
use App\Repositories\LessonRepository;
use App\Services\PurchaseCheckerService;

final class LessonService
{
    public function __construct(
        private readonly LessonRepository       $lessonRepository,
        private readonly PurchaseCheckerService $purchaseCheckerService,
    )
    {
    }

    /**
     * @throws ContentNotPurchasedException
     */
    public function getAll(array $params = []): mixed
    {
        $this->checkPurchased($params['course_id'] ?? null);

        $params['sort'] = 'sort';
        $params['status'] = true;

        return $this->lessonRepository->getAll($params);
    }

    /**
     * @throws ContentNotPurchasedException
     */
    public function show(int $id): mixed
    {
        if (!$this->purchaseCheckerService->isLessonPurchased($id)) {
            throw new ContentNotPurchasedException();
        }

        return $this->lessonRepository->getById($id);
    }

    /**
     * @throws ContentNotPurchasedException
     */
    private function checkPurchased(int|null $courseId): void
    {
        if ($courseId) {
            if (!$this->purchaseCheckerService->isCoursesPurchased([$courseId])) {
                throw new ContentNotPurchasedException();
            }

            return;
        }

        throw new ContentNotPurchasedException();
    }

    public function finishLesson(int $id): bool
    {
        $this->lessonRepository->finishLesson($id, auth()->id());

        return true;
    }
}
