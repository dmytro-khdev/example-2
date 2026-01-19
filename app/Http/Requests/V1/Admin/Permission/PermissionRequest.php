<?php

namespace App\Http\Requests\V1\Admin\Permission;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *      title="Product request",
 *      description="Product request body data",
 *      type="object",
 *      required={"group", "description", "permission"}
 * ),
* @OA\Property( property="group", type="varchar", title="Group", example="Group"),
* @OA\Property( property="description", type="varchar", title="Description", example="Description"),
* @OA\Property( property="permission", type="varchar", title="Permission", example="Permission"),
 */
class PermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group' => ['required'],
            'description' => ['required'],
            'permission' => ['required'],
        ];
    }
}
