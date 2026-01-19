<?php

namespace App\Repositories;

use App\Models\Course;

class CourseRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Course::class;

        $this->filters = ['category_id', 'status'];
        $this->sorts = ['sort'];

    }

    public function getByUrl(string $url): mixed
    {
        return $this->model::whereUrl($url)->firstOrFail();
    }

    public function create(array $data): mixed
    {
        $course = $this->model::create($data);

        if (isset($data['categories'])) {
            $course->categories()->sync($data['categories']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($course, $data['translations']);
        }

        return $course;
    }

    private function updateTranslations(Course $course, array $translations): void
    {
        $course->translations()->delete();

        foreach ($translations as $translation) {
            $course->translations()->create($translation);
        }
    }

    public function update(array $data, int $id): mixed
    {
        $course = $this->model::where('id', $id)->first();
        $course->update($data);

        if (isset($data['categories'])) {
            $course->categories()->sync($data['categories']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($course, $data['translations']);
        }

        return $course;
    }

    public function getCoursesByModuleIds(array $moduleIds): mixed
    {
        return $this->model::whereHas('modules', function ($q) use ($moduleIds) {
            $q->whereIn('id', $moduleIds);
        })->first();
    }

    public function getCourseByLessonIds(int $lessonIds): mixed
    {
        return $this->model::whereHas('modules', function ($q) use ($lessonIds) {
            $q->whereHas('lessons', function ($q) use ($lessonIds) {
                $q->whereIn('id', $lessonIds);
            });
        })->first();
    }

    public function getAllByPurchases(int $userId, array $params): mixed
    {
        return $this->model::whereHas('purchases', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->get();
    }

    protected function filterCategoryId(object $builder, string $categoryId): void
    {
        $builder->whereHas('categories', function ($q) use ($categoryId) {
            $q->whereId($categoryId);
        });
    }
}
