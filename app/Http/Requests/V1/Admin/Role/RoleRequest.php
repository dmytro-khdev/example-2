<?php

namespace App\Http\Requests\V1\Admin\Role;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *      title="Product request",
 *      description="Product request body data",
 *      type="object",
 *      required={"name"}
 * ),
* @OA\Property( property="name", type="varchar", title="Name", example="Name"),
 */
class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required'],
            'permissions' => ['sometimes'],
        ];
    }
}
