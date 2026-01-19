<?php

namespace App\Http\Resources\Admin\Quiz;

use Illuminate\Http\Resources\Json\ResourceCollection;

class QuizCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($lesson) {
                return [
                    'id' => $lesson->id,
                    'sort' => $lesson->sort,
                    'status' => (bool)$lesson->status,
                    'translations' => $lesson->translations,
                    'modules' => $lesson->modules->map(function ($entity) {
                        return [
                            'id' => $entity->id,
                            'translations' => $entity->translations,
                        ];
                    }),
                    'created_at' => $lesson->created_at,
                    'updated_at' => $lesson->updated_at,
                ];
            }),
            'links' => [
                'self' => 'link-value',
            ],
        ];
    }
}
