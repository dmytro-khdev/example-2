<?php

namespace App\Http\Requests\V1\Admin\Lesson;

use App\Models\Module;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @OA\Schema(
 *      title="Module request",
 *      description="Module request body data",
 *      type="object",
 *      required={"sort", "status"}
 * ),
 * @OA\Property( property="sort", type="int", title="Sort", example="0"),
 * @OA\Property( property="status", type="tinyint", title="Status", example="1"),
 * @OA\Property(property="image", type="object", @OA\Property(property="id", type="integer"),),
 * @OA\Property(property="banner", type="object", @OA\Property(property="id",type="integer"),),
 * @OA\Property(
 * property="translations",
 * type="array",
 *      @OA\Items(
 *          required={"title", "language", "name"},
 *          @OA\Property(property="language", type="string"),
 *          @OA\Property(property="name", type="string"),
 *          @OA\Property(property="description", type="string"),
 *          @OA\Property(property="short_description", type="string"),
 *      )
 * ),
 * @OA\Property( property="modules", type="array", @OA\Items(type="integer", title="module_id", example="1")),
 */
class LessonRequest extends FormRequest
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
            'image.id' => ['sometimes', 'nullable', 'exists:' . Media::class . ',id'],
            'banner.id' => ['sometimes', 'nullable', 'exists:' . Media::class . ',id'],
            'translations.*.language' => ['required'],
            'translations.*.name' => ['required'],
            'translations.*.description' => ['sometimes'],
            'translations.*.short_description' => ['sometimes'],
            'modules' => ['sometimes'],
            'modules.*' => ['exists:'.Module::class.',id'],
        ];
    }
}
