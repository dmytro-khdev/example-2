<?php

namespace App\Http\Resources\Content;

use Illuminate\Http\Resources\Json\JsonResource;

class MeetingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => 'meeting',
            'sort' => $this->sort,
            'start_at' => $this->start_at,
            'finish_at' => $this->finish_at,
            'lesson_id' => $this->lessons->first()?->id,
        ];
    }
}
