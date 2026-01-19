<?php

namespace App\Http\Resources\Admin\Content;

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
            'translations' => $this->translations,
        ];
    }
}
