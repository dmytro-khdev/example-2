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
 * @OA\Property( property="type", type="string", example="entryText"),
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
 *  )
 */
class EntryTextRequest extends FormRequest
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
            'translations.*.description' => ['required']
        ];
    }
}
