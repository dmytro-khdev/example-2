<?php

namespace App\Http\Requests\V1\Admin\Question;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Content request",
 *      description="Content request body data",
 *      type="object",
 *      required={"quiz_id", "type", "sort", "check_needed"}
 * ),
 * @OA\Property( property="quiz_id", type="int", example="1"),
 * @OA\Property( property="type", type="string", example="correctChoice"),
 * @OA\Property( property="sort", type="int"),
 * @OA\Property( property="check_needed", type="bool"),
 * @OA\Property(
 *      property="translations",
 *      type="array",
 *      @OA\Items(
 *          required={"name", "language", "text"},
 *          @OA\Property(property="name", type="string"),
 *          @OA\Property(property="language", type="string"),
 *          @OA\Property(property="description", type="string"),
 *      )
 *  ),
 * @OA\Property(
 *       property="variants",
 *       type="array",
 *       @OA\Items(
 *           required={"sort", "is_correct"},
 *           @OA\Property(property="sort", type="int"),
 *           @OA\Property(property="is_correct", type="bool"),
 *           @OA\Property(
 *              property="translations",
 *              type="array",
 *              @OA\Items(
 *                  required={"name", "language", "text"},
 *                  @OA\Property(property="language", type="string"),
 *                  @OA\Property(property="name", type="string"),
 *             )
 *          ),
 *       )
 *   )
 */
class CorrectChoiceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'quiz_id' => ['required'],
            'type' => ['required'],
            'sort' => ['required'],
            'check_needed' => ['required'],

            'translations.*.language' => ['required'],
            'translations.*.name' => ['required'],
            'translations.*.description' => ['required'],

            'variants.*.sort' => ['required'],
            'variants.*.is_correct' => ['required'],
            'variants.*.translations.*.language' => ['required'],
            'variants.*.translations.*.name' => ['required'],
        ];
    }
}
