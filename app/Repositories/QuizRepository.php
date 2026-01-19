<?php

namespace App\Repositories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Model;

class QuizRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Quiz::class;

        $this->filters = ['status'];
        $this->sorts = ['sort'];
    }

    public function update(array $data, int $id): mixed
    {
        $quiz = $this->model::where('id', $id)->first();

        $quiz->update($data);

        if (isset($data['modules'])) {
            $quiz->modules()->sync($data['modules']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($quiz, $data['translations']);
        }

        return $quiz;
    }

    private function updateTranslations(Quiz $quiz, array $translations): void
    {
        $quiz->translations()->delete();

        foreach ($translations as $translation) {
            $quiz->translations()->create($translation);
        }
    }

    public function create(array $data): mixed
    {
        $quiz = $this->model::create($data);

        if (isset($data['modules'])) {
            $quiz->modules()->sync($data['modules']);
        }

        if (isset($data['translations'])) {
            $this->updateTranslations($quiz, $data['translations']);
        }

        return $quiz;
    }

    public function finishQuiz(int $id, int $userId, float $score) : Model
    {
        $quiz = $this->model::where('id', $id)->first();

        return $quiz->learningProgress()->create([
            'user_id' => $userId,
            'score' => $score,
        ]);
    }
}
