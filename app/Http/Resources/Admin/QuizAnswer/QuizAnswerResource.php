<?php

namespace App\Http\Resources\Admin\QuizAnswer;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizAnswerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'answerable_id' => $this->answerable_id,
            'answerable_type' => $this->answerable_type,
            'answer' => $this->answer,
            'is_correct' => $this->is_correct,
            'is_checked' => $this->is_checked,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
