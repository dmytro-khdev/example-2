<?php

namespace App\Services\Api\V1;

use App\Repositories\CourseRepository;
use App\Repositories\ModuleRepository;
use App\Services\PurchaseCheckerService;

final class CourseService
{
    public function __construct(
        private readonly CourseRepository       $courseRepository,
        private readonly ModuleRepository       $moduleRepository,
        private readonly PurchaseCheckerService $purchaseCheckerService,
    )
    {
    }

    public function getAll(array $params = []): mixed
    {
        $params['sort'] = 'sort';
        $params['status'] = true;

        $courses = $this->courseRepository->getAll($params);

        foreach ($courses as $course) {
            $course['is_purchased'] = $this->purchaseCheckerService->isCoursesPurchased([$course->id]);
        }

        return $courses;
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
