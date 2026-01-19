<?php

namespace App\Repositories;

use App\Helpers\RelationHelper;
use App\Models\Lesson;

class ContentRepository extends BaseRepository
{
    public function __construct()
    {
        // !owner content
        $this->model = Lesson::class;

        $this->filters = ['status'];
        $this->sorts = ['sort'];
    }

    public function create(array $data): mixed
    {
        $parent = $this->model::findOrFail($data['lesson_id']);

        $content = $parent->{$data['type']}()->create($data);

        RelationHelper::saveRelationRecursive($content, $data);

        return $content;
    }

    public function update(array $data, int $id): mixed
    {
        $parent = $this->model::findOrFail($data['lesson_id']);

        $content = $parent->{$data['type']}->where('id', $id)->first();

        if ($content) {
            $content->update($data);

            RelationHelper::saveRelationRecursive($content, $data);

            return $content;
        }

        return null;
    }

    public function deleteContent(array $data, int $id): mixed
    {
        $parent = $this->model::find($data['lesson_id']);

        return $parent->{$data['type']}->where('id', $id)->first()?->delete();
    }
}
