<?php

namespace App\Http\Requests\V1\Admin\Module;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *      title="Module request",
 *      description="Module request body data",
 *      type="object",
 *      required={"sort", "status"}
 * ),
 * @OA\Property( property="sort", type="int", title="Sort", example="0"),
 * @OA\Property( property="status", type="tinyint", title="Status", example="1"),
 * @OA\Property(
 *  property="translations",
 *  type="array",
 *  @OA\Items(
 *      required={"title", "language", "name"},
 *      @OA\Property(property="language", type="string"),
 *      @OA\Property(property="name", type="string"),
 *      @OA\Property(property="description", type="string"),
 *      @OA\Property(property="short_description", type="string"),
 *  )
 * ),
 * @OA\Property( property="courses", type="array", @OA\Items(type="integer", title="course_id", example="1")),
 */
class ModuleRequest extends FormRequest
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
            'translations.*.short_description' => ['sometimes'],
            'courses' => ['sometimes'],
            'courses.*' => ['exists:'.Course::class.',id'],
        ];
    }
}
