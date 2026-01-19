<?php

namespace App\Http\Requests\V1\Admin\Page;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @OA\Schema(
 *      title="Page request",
 *      description="Page request body data",
 *      type="object",
 *      required={}
 * ),
 * @OA\Property(property="url", type="string"),
 * @OA\Property(property="status", type="tinyint", title="status", example="1"),
 * @OA\Property(property="image", type="object", @OA\Property(property="id", type="integer", example="null"),),
 * @OA\Property(property="banner", type="object", @OA\Property(property="id",type="integer", example="null"),),
 * @OA\Property(
 *     property="translations",
 *     type="array",
 *     @OA\Items(
 *         required={"title", "language", "name"},
 *         @OA\Property(property="title", type="string"),
 *         @OA\Property(property="language", type="string"),
 *         @OA\Property(property="name", type="string"),
 *         @OA\Property(property="description", type="string"),
 *         @OA\Property(property="meta_title", type="string"),
 *         @OA\Property(property="meta_description", type="string"),
 *     )
 * )
 */
class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => ['required', Rule::unique('pages')->ignore($this->id)],
            'status' => ['required'],
            'image.id' => ['sometimes', 'nullable', 'exists:' . Media::class . ',id'],
            'banner.id' => ['sometimes', 'nullable', 'exists:' . Media::class . ',id'],
            'translations.*.language' => ['required'],
            'translations.*.name' => ['required'],
            'translations.*.description' => ['sometimes'],
            'translations.*.meta_title' => ['sometimes'],
            'translations.*.meta_description' => ['sometimes'],
        ];
    }
}
