<?php

namespace App\Http\Resources\Question;

use App\Helpers\TranslationHelper;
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
            ...TranslationHelper::getTranslation($this->resource),
            'variants' => $this->variants->map(function ($variant) use ($request) {
                return [...$variant->toArray(), ...TranslationHelper::getTranslation($variant),];
            }),
        ];
    }
}
