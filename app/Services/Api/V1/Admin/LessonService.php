<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\LessonRepository;

class LessonService
{
    public function __construct(private readonly LessonRepository $lessonRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->lessonRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->lessonRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        $lesson = $this->lessonRepository->create($data);

        $lesson->syncMedia($data['image'] ?? null, 'image');
        $lesson->syncMedia($data['banner'] ?? null, 'banner');

        return $lesson;
    }

    public function update(array $data, int $id): mixed
    {
        $lesson = $this->lessonRepository->update($data, $id);

        $lesson->syncMedia($data['image'] ?? null, 'image');
        $lesson->syncMedia($data['banner'] ?? null, 'banner');

        return $lesson;
    }

    public function destroy(int $id): mixed
    {
        return $this->lessonRepository->delete($id);
    }
}
