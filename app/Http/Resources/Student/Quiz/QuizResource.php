<?php

namespace App\Http\Resources\Student\Quiz;

use App\Helpers\DynamicResourceHelper;
use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'modules' => $this->modules,
            'questions' => $this->questions->pluck('questionable')->sortBy('sort')->map(function ($content) {
                return DynamicResourceHelper::getQuestionResource($content::TYPE, $content);
            }),
            ...TranslationHelper::getTranslation($this->resource, $request->header('Accept-Language') ?? config('app.locale'))
        ];
    }
}
