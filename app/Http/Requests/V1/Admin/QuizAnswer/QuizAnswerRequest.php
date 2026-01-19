<?php

namespace App\Http\Requests\V1\Admin\QuizAnswer;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *      title="QuizAnswer request",
 *      description="QuizAnswer request body data",
 *      type="object",
 *      required={"answerable_id", "answerable_type", "answer", "is_correct", "is_checked"}
 * ),
* @OA\Property( property="answerable_id", type="varchar", title="Answerable_id", example="Answerable_id"),
* @OA\Property( property="answerable_type", type="varchar", title="Answerable_type", example="Answerable_type"),
* @OA\Property( property="answer", type="varchar", title="Answer", example="Answer"),
* @OA\Property( property="is_correct", type="tinyint", title="Is_correct", example="Is_correct"),
* @OA\Property( property="is_checked", type="tinyint", title="Is_checked", example="Is_checked"),
 */
class QuizAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'answerable_id' => ['required'],
            'answerable_type' => ['required'],
            'answer' => ['required'],
            'is_correct' => ['sometimes'],
            'is_checked' => ['sometimes'],
        ];
    }
}
