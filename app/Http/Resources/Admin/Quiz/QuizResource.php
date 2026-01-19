<?php

namespace App\Http\Resources\Admin\Quiz;

use App\Helpers\DynamicResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'translations' => $this->translations,
            'modules' => $this->modules->map(function ($entity) {
                return [
                    'id' => $entity->id,
                    'translations' => $entity->translations,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'questions' => $this->questions->pluck('questionable')->sort('sort')->map(function ($content) {
                return DynamicResourceHelper::getQuestionAdminResource($content::TYPE, $content);
            })
        ];
    }
}
