<?php

namespace App\Http\Resources\Course;

use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseLearningResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'price' => $this->price,
            'is_purchased' => $this->is_purchased ?? false,
            'is_free' => $this->is_free ?? false,
            'image' => $this->getMedia('image')->first(),
            'banner' => $this->getMedia('banner')->first(),
            ...TranslationHelper::getTranslation($this->resource,$request->header('Accept-Language') ?? config('app.locale')),
            'modules' => $this->modules?->map(function ($module) use ($request) {
                return [
                    'id' => $module->id,
                    'status' => $module->status,
                    'sort' => $module->sort,
                    ...TranslationHelper::getTranslation($module,$request->header('Accept-Language') ?? config('app.locale')),
                    'content' => $module->content?->map(function ($content) use ($request) {
                        return [
                            'id' => $content->id,
                            'type' => strtolower(str_replace('App\Models\\', '', get_class($content))),
                            'status' => $content->status,
                            'sort' => $content->sort,
                            'finished' => $content->learningProgress()->exists(),
                            ...TranslationHelper::getTranslation($content, $request->header('Accept-Language') ?? config('app.locale')),
                        ];
                    }),
                ];
            }),
        ];
    }
}
