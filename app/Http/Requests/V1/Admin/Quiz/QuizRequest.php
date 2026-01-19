<?php

namespace App\Http\Requests\V1\Admin\Quiz;

use App\Models\Module;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @OA\Schema(
 *      title="Quiz request",
 *      description="Quiz request body data",
 *      type="object",
 *      required={"sort", "status"}
 * ),
 * @OA\Property( property="sort", type="int", title="Sort", example="0"),
 * @OA\Property( property="status", type="tinyint", title="Status", example="1"),
 * @OA\Property(
 * property="translations",
 * type="array",
 *      @OA\Items(
 *          required={"title", "language", "name"},
 *          @OA\Property(property="language", type="string"),
 *          @OA\Property(property="name", type="string"),
 *          @OA\Property(property="description", type="string"),
 *      )
 * ),
 * @OA\Property( property="modules", type="array", @OA\Items(type="integer", title="module_id", example="1")),
 */
class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sort' => ['required'],
            'status' => ['required'],
            'translations.*.language' => ['required'],
            'translations.*.name' => ['required'],
            'translations.*.description' => ['sometimes'],
            'modules' => ['sometimes'],
            'modules.*' => ['exists:'.Module::class.',id'],
        ];
    }
}
