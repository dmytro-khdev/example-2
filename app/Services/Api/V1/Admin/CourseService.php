<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\CourseRepository;

class CourseService
{
    public function __construct(private readonly CourseRepository $courseRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->courseRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->courseRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        $course = $this->courseRepository->create($data);

        $course->syncMedia($data['image'] ?? null, 'image');
        $course->syncMedia($data['banner'] ?? null, 'banner');

        return $course;
    }

    public function update(array $data, int $id): mixed
    {
        $course = $this->courseRepository->update($data, $id);

        $course->syncMedia($data['image'] ?? null, 'image');
        $course->syncMedia($data['banner'] ?? null, 'banner');

        return $course;
    }

    public function destroy(int $id): mixed
    {
        return $this->courseRepository->delete($id);
    }
}
