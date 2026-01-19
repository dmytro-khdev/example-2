<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\CategoryRepository;

class CategoryService
{
    public function __construct(private readonly CategoryRepository $courseCategoryRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->courseCategoryRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
        return $this->courseCategoryRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        $courseCategory = $this->courseCategoryRepository->create($data);

        $courseCategory->syncMedia($data['image'] ?? null, 'image');
        $courseCategory->syncMedia($data['banner'] ?? null, 'banner');

        return $courseCategory;
    }

    public function update(array $data, int $id): mixed
    {
        $courseCategory = $this->courseCategoryRepository->update($data, $id);

        $courseCategory->syncMedia($data['image'] ?? null, 'image');
        $courseCategory->syncMedia($data['banner'] ?? null, 'banner');

        return $courseCategory;
    }

    public function destroy(int $id): mixed
    {
        return $this->courseCategoryRepository->delete($id);
    }
}
