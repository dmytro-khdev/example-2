<?php

namespace App\Http\Resources\Admin\Lesson;

use App\Helpers\DynamicResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'image' => $this->getMedia('image')->first(),
            'banner' => $this->getMedia('banner')->first(),
            'translations' => $this->translations,
            'modules' => $this->modules->map(function ($entity) {
                return [
                    'id' => $entity->id,
                    'translations' => $entity->translations,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'content' => $this->content->pluck('contentable')->sort('sort')->map(function ($content) {
                return DynamicResourceHelper::getContentResource($content::TYPE, $content);
            })
        ];
    }
}
