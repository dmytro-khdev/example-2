<?php

namespace App\Services;

use App\Models\Course;
use App\Repositories\CourseRepository;
use App\Repositories\ModuleRepository;
use App\Repositories\PurchaseRepository;

class PurchaseCheckerService
{
    public function __construct(
        private readonly PurchaseRepository $purchaseRepository,
        private readonly CourseRepository   $courseRepository,
        private readonly ModuleRepository   $moduleRepository
    )
    {
    }

    public function isCoursesPurchased(array $courseIds): bool
    {
        if (auth()->check()) {
            $purchase = $this->purchaseRepository->getByCourseIdsAndUserId(auth()->id(), $courseIds);
            if ($purchase) {
                return true;
            }
        }

        return false;
    }

    public function isModulePurchased(int $moduleId): bool
    {
        $courses = $this->courseRepository->getCoursesByModuleIds([$moduleId]);

        return $courses && $this->isCoursesPurchased($courses->pluck('id')->toArray());
    }

    public function isLessonPurchased(int $lessonId): bool
    {
        $modules = $this->moduleRepository->getModulesByLessonIds([$lessonId]);
        $courses = $this->courseRepository->getCoursesByModuleIds($modules->pluck('id')->toArray());

        return $this->isCoursesPurchased($courses->pluck('id')->toArray());
    }

    public function isQuizPurchased(int $quizId): bool
    {
        $modules = $this->moduleRepository->getModulesByQuizIds([$quizId]);
        $courses = $this->courseRepository->getCoursesByModuleIds($modules->pluck('id')->toArray());

        return $this->isCoursesPurchased($courses->pluck('id')->toArray());
    }
}
