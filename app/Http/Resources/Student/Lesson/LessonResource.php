<?php

namespace App\Http\Resources\Student\Lesson;

use App\Helpers\DynamicResourceHelper;
use App\Helpers\TranslationHelper;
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
            'finished' => $this->learningProgress()->exists(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'modules' => $this->modules,
            'content' => $this->content->pluck('contentable')->sortBy('sort')->map(function ($content) {
                return DynamicResourceHelper::getContentResource($content::TYPE, $content);
            }),
            ...TranslationHelper::getTranslation($this->resource, $request->header('Accept-Language') ?? config('app.locale'))
        ];
    }
}
