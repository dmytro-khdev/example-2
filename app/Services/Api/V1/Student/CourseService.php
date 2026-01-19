<?php

namespace App\Services\Api\V1\Student;

use App\Repositories\CourseRepository;
use App\Repositories\ModuleRepository;
use App\Services\PurchaseCheckerService;
use Illuminate\Support\Facades\Auth;

final class CourseService
{
    public function __construct(
        private readonly CourseRepository       $courseRepository,
        private readonly ModuleRepository       $moduleRepository,
        private readonly PurchaseCheckerService $purchaseCheckerService,
    )
    {
    }

    public function getAllByAuthUser(array $params = []): mixed
    {
        $params['sort'] = 'sort';
        $params['status'] = true;

        return $this->courseRepository->getAllByPurchases(Auth::id(), $params);
    }

    public function show(string $url): mixed
    {
        $course = $this->courseRepository->getByUrl($url);
        $course['is_purchased'] = $this->purchaseCheckerService->isCoursesPurchased([$course->id]);

        return $course;
    }

    public function learning(string $url): mixed
    {
        $course = $this->courseRepository->getByUrl($url);
        $course['is_purchased'] = $this->purchaseCheckerService->isCoursesPurchased([$course->id]);

        $course['modules'] = $this->moduleRepository->getModulesByCourseIdWithContent($course->id);

        return $course;
    }
}
