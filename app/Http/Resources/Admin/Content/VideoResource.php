<?php

namespace App\Http\Resources\Admin\Content;

use Illuminate\Http\Resources\Json\JsonResource;

class VideoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => 'video',
            'video_type' => $this->type,
            'url' => $this->url,
            'sort' => $this->sort,
            'lesson_id' => $this->lessons->first()?->id,
        ];
    }
}
