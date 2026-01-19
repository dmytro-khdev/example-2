<?php

namespace App\Http\Resources\Question;

use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class EntryTextResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->getModel()::TYPE,
            'sort' => $this->sort,
            'check_needed' => $this->check_needed,
            'quiz_id' => $this->quizzes->first()?->id,
            ...TranslationHelper::getTranslation($this->resource),
        ];
    }
}
