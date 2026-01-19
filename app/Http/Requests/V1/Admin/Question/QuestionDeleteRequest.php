<?php

namespace App\Http\Requests\V1\Admin\Question;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *      title="Content request",
 *      description="Content request body data",
 *      type="object",
 *      required={"quiz_id", "type"}
 * ),
* @OA\Property( property="quiz_id", type="int", title="quiz_id", example="1"),
* @OA\Property( property="type", type="int", title="question type", example="correctChoice"),
 */
class QuestionDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quiz_id' => ['required'],
            'type' => ['required'],
        ];
    }
}
