<?php

namespace App\Http\Resources\Admin\QuizAnswer;

use Illuminate\Http\Resources\Json\ResourceCollection;

class QuizAnswerCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection,
            'links' => [
                'self' => 'link-value',
            ],
        ];
    }
}
