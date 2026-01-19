<?php

namespace App\Http\Resources\Admin\Question;

use Illuminate\Http\Resources\Json\JsonResource;

class CorrectChoiceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->getModel()::TYPE,
            'sort' => $this->sort,
            'check_needed' => $this->check_needed,
            'quiz_id' => $this->quizzes->first()?->id,
            'translations' => $this->translations,
            'variants' => $this->variants->makeVisible('is_correct')->load('translations'),
        ];
    }
}
