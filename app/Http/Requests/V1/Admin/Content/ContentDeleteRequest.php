<?php

namespace App\Http\Requests\V1\Admin\Content;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *      title="Content request",
 *      description="Content request body data",
 *      type="object",
 *      required={"lesson_id", "type"}
 * ),
* @OA\Property( property="lesson_id", type="int", title="Lesson_id", example="Lesson_id"),
* @OA\Property( property="type", type="int", title="Lesson_content_id", example="text"),
 */
class ContentDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id' => ['required'],
            'type' => ['required'],
        ];
    }
}
