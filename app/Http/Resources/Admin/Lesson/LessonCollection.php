<?php

namespace App\Http\Resources\Admin\Lesson;

use Illuminate\Http\Resources\Json\ResourceCollection;

class LessonCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($lesson) {
                return [
                    'id' => $lesson->id,
                    'sort' => $lesson->sort,
                    'status' => (bool)$lesson->status,
                    'image' => $lesson->getMedia('image')->first(),
                    'banner' => $lesson->getMedia('banner')->first(),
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
