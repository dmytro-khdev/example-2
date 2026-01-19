<?php

namespace App\Http\Requests\V1\Admin\Question;

use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
{
    public function rules(): array
    {
        $class = __NAMESPACE__ . '\\' . ucfirst($this->type) . 'Request';

        if (class_exists($class)) {
            return (new $class())->rules();
        }

        return [
            'quiz_id' => ['required'],
            'type' => ['required'],
            'sort' => ['required'],
        ];
    }
}
