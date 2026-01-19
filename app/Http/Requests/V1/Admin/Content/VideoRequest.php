<?php

namespace App\Http\Requests\V1\Admin\Content;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 * title="Content request",
 * description="Content request body data",
 * type="object",
 * required={"lesson_id", "type", "sort"}
 * ),
 * @OA\Property( property="lesson_id", type="int", title="Lesson_id", example="1"),
 * @OA\Property( property="type", type="int", title="type", example="text"),
 * @OA\Property( property="sort", type="int", title="sort", example="0"),
 * @OA\Property( property="url", type="string", title="url", example="video-url"),
 */
class VideoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lesson_id' => ['required'],
            'type' => ['required'],
            'sort' => ['required'],
            'url' => ['required'],
        ];
    }
}
