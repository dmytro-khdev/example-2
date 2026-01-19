<?php

namespace App\Repositories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Model;

class LessonRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Lesson::class;

        $this->filters = ['module_id', 'status'];
        $this->sorts = ['sort'];
    }

    public function create(array $data): mixed
    {
        $lesson = $this->model::create($data);

        if (isset($data['modules'])) {
            $lesson->modules()->sync($data['modules']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($lesson, $data['translations']);
        }

        return $lesson;
    }

    public function update(array $data, int $id): mixed
    {
        $lesson = $this->model::where('id', $id)->first();
        $lesson->update($data);

        if (isset($data['modules'])) {
            $lesson->modules()->sync($data['modules']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($lesson, $data['translations']);
        }

        return $lesson;
    }

    private function updateTranslations(Lesson $lesson, array $translations): void
    {
        $lesson->translations()->delete();

        foreach ($translations as $translation) {
            $lesson->translations()->create($translation);
        }
    }

    protected function filterModuleId(object $builder, string $moduleId): void
    {
        $builder->whereHas('modules', function ($q) use ($moduleId) {
            $q->whereId($moduleId);
        });
    }

    public function finishLesson(int $id, int $userId): Model
    {
        $lesson = $this->model::where('id', $id)->first();

        return $lesson->learningProgress()->create(['user_id' => $userId]);
    }
}
