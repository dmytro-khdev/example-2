<?php

namespace App\Repositories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Collection;

class ModuleRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Module::class;

        $this->filters = ['course_id', 'status'];
        $this->sorts = ['sort'];
    }

    public function create(array $data): mixed
    {
        $module = $this->model::create($data);

        if (isset($data['courses'])) {
            $module->courses()->sync($data['courses']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($module, $data['translations']);
        }

        return $module;
    }

    public function update(array $data, int $id): mixed
    {
        $module = $this->model::where('id', $id)->first();
        $module->update($data);

        if (isset($data['courses'])) {
            $module->courses()->sync($data['courses']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($module, $data['translations']);
        }

        return $module;
    }

    private function updateTranslations(Module $module, array $translations): void
    {
        $module->translations()->delete();

        foreach ($translations as $translation) {
            $module->translations()->create($translation);
        }
    }

    protected function filterCourseId(object $builder, string $courseId): void
    {
        $builder->whereHas('courses', function ($q) use ($courseId) {
            $q->whereId($courseId);
        });
    }

    public function getModulesByLessonIds(array $lessonIds): Collection
    {
        return $this->model::whereHas('lessons', function ($q) use ($lessonIds) {
            $q->whereIn('id', $lessonIds);
        })->get();
    }

    public function getModulesByQuizIds(array $quizIds): Collection
    {
        return $this->model::whereHas('quizzes', function ($q) use ($quizIds) {
            $q->whereIn('id', $quizIds);
        })->get();
    }

    public function getModulesByCourseIdWithContent(int $courseId): \Illuminate\Support\Collection
    {
        $modules = $this->model::whereHas('courses', function ($q) use ($courseId) {
            $q->where('id', $courseId);
        })
            ->with('lessons', 'quizzes')->get();

        return $modules->map(function ($module) {
            $module->content = $module->lessons->push(...$module->quizzes)->sortBy('sort');
            unset($module->lessons, $module->quizzes);
            return $module;
        });
    }
}
