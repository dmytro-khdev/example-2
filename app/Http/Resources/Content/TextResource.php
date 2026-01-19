<?php

namespace App\Http\Resources\Content;

use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class TextResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => 'text',
            'sort' => $this->sort,
            'lesson_id' => $this->lessons->first()?->id,
            ...TranslationHelper::getTranslation($this->resource, $request->header('Accept-Language') ?? config('app.locale'))
        ];
    }
}
