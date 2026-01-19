<?php

namespace App\Http\Resources\Course;

use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            'image' => $this->getMedia('image')->first() ?? null,
            'banner' => $this->getMedia('banner')->first() ?? null,
            ...TranslationHelper::getTranslation($this->resource,$request->header('Accept-Language') ?? config('app.locale')),
        ];
    }
}
