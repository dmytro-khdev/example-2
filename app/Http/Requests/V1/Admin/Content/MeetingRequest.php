<?php

namespace App\Http\Requests\V1\Admin\Content;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Content request",
 *      description="Content request body data",
 *      type="object",
 *      required={"lesson_id", "type", "sort", "start_at", "finish_at"}
 * ),
 * @OA\Property( property="lesson_id", type="int", title="Lesson_id", example="1"),
 * @OA\Property( property="type", type="int", title="type", example="meetibg"),
 * @OA\Property( property="sort", type="int", title="sort", example="0"),
 * @OA\Property( property="start_at", type="int", title="start_at", example="0"),
 * @OA\Property( property="finish_at", type="int", title="finish_at", example="0"),

 */
class MeetingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lesson_id' => ['required'],
            'type' => ['required'],
            'sort' => ['required'],
            'start_at' => ['sometimes'],
            'finish_at' => ['sometimes'],
        ];
    }
}
