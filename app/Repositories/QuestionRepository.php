<?php

namespace App\Repositories;

use App\Helpers\RelationHelper;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class QuestionRepository extends BaseRepository
{
    public function __construct()
    {
        // !owner question
        $this->model = Quiz::class;

        $this->filters = ['status'];
        $this->sorts = ['sort'];
    }

    public function create(array $data): mixed
    {
        $parent = $this->model::findOrFail($data['quiz_id']);

        if (!$parent) {
            throw new ModelNotFoundException('Quiz not found');
        }

        $question = $parent->{$data['type']}()->create($data);

        RelationHelper::saveRelationRecursive($question, $data);

        return $question;
    }

    public function update(array $data, int $id): mixed
    {
        $parent = $this->model::findOrFail($data['quiz_id']);

        $question = $parent->{$data['type']}->where('id', $id)->first();

        if ($question) {
            $question->update($data);

            RelationHelper::saveRelationRecursive($question, $data);

            return $question;
        }

        return null;
    }

    public function deleteContent(array $data, int $id): mixed
    {
        $parent = $this->model::find($data['quiz_id']);

        return $parent->{$data['type']}->where('id', $id)->first()?->delete();
    }
}
