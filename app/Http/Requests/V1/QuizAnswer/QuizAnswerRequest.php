<?php

namespace App\Http\Requests\V1\QuizAnswer;

use Illuminate\Foundation\Http\FormRequest;

class QuizAnswerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'quiz_id' => ['required'],
            'answers' => ['required'],
            'answers.correctChoice' => ['sometimes'],
            'answers.entryText' => ['sometimes'],
        ];
    }
}
