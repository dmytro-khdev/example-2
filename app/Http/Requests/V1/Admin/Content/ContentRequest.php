<?php

namespace App\Http\Requests\V1\Admin\Content;

use Illuminate\Foundation\Http\FormRequest;

class ContentRequest extends FormRequest
{
    public function rules(): array
    {
        $class = __NAMESPACE__ . '\\' . ucfirst($this->type) . 'Request';
        if (class_exists($class)) {
            return (new $class())->rules();
        }

        return [
            'lesson_id' => ['required'],
            'type' => ['required'],
            'sort' => ['required'],
        ];
    }
}
