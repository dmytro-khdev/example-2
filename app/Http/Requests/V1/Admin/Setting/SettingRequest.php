<?php

namespace App\Http\Requests\V1\Admin\Setting;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Setting request",
 *      description="Setting request body data",
 *      type="object",
 *      required={"key", "value"}
 * ),
 * @OA\Property(
 *       property="settings",
 *       type="array",
 *       @OA\Items(
 *           required={"value"},
 *            @OA\Property( property="key", type="varchar", title="Key", example="Key"),
 *            @OA\Property( property="value", type="json", title="Value", example="Value"),
 *            @OA\Property(
 *              property="translations",
 *              type="array",
 *              @OA\Items(
 *                  required={"language","value"},
 *                  @OA\Property(property="language", type="string"),
 *                  @OA\Property(property="value", type="string"),
 *              )
 *          )
 *       )
 *   )
 */
class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'settings.*.key' => 'required',
            'settings.*.value' => ['sometimes', 'nullable'],
            'settings.*.translations.*.language' => 'sometimes',
            'settings.*.translations.*.value' => 'sometimes',
        ];
    }
}
