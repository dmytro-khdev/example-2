<?php

namespace App\Http\Resources\Student\Lesson;

use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\ResourceCollection;

class LessonCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($lesson) use ($request) {
                return [
                    'id' => $lesson->id,
                    'sort' => $lesson->sort,
                    'status' => (bool)$lesson->status,
                    'image' => $lesson->getMedia('image')->first(),
                    'banner' => $lesson->getMedia('banner')->first(),
                    'module_name' => TranslationHelper::getTranslationField(
                        $lesson->modules->first(),
                        $request->header('Accept-Language') ?? config('app.locale'),
                        'name'),
                    ...TranslationHelper::getTranslation($lesson->resource, $request->header('Accept-Language') ?? config('app.locale')),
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
