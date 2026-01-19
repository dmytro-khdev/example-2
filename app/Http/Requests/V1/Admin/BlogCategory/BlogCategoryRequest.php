<?php

namespace App\Http\Requests\V1\Admin\BlogCategory;

use App\Models\BlogCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @OA\Schema(
 *      title="BlogCategory request",
 *      description="BlogCategory request body data",
 *      type="object",
 *      required={"parent_id", "url", "sort", "status"}
 * ),
 * @OA\Property(property="parent_id", type="integer", example="null"),
 * @OA\Property(property="url", type="string"),
 * @OA\Property(property="sort", type="integer"),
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
 *         @OA\Property(property="short_description", type="string"),
 *         @OA\Property(property="meta_title", type="string"),
 *         @OA\Property(property="meta_description", type="string"),
 *     )
 * )
 */
class BlogCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parent_id' => ['sometimes', 'nullable', 'exists:' . BlogCategory::class . ',id'],
            'url' => ['required', Rule::unique('blog_categories')->ignore($this->id)],
            'sort' => ['required'],
            'status' => ['required'],
            'image.id' => ['sometimes', 'nullable', 'exists:' . Media::class . ',id'],
            'banner.id' => ['sometimes', 'nullable', 'exists:' . Media::class . ',id'],
            'translations.*.language' => ['required'],
            'translations.*.name' => ['required'],
            'translations.*.description' => ['sometimes'],
            'translations.*.short_description' => ['sometimes'],
            'translations.*.meta_title' => ['sometimes'],
            'translations.*.meta_description' => ['sometimes'],
        ];
    }
}
