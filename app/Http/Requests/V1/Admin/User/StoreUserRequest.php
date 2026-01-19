<?php

namespace App\Http\Requests\V1\Admin\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Product request",
 *      description="Product request body data",
 *      type="object",
 *      required={"name", "email", "password", "status"}
 * ),
 * @OA\Property( property="name", type="varchar", title="Name", example="Name"),
 * @OA\Property( property="email", type="varchar", title="Email", example="email@gmail.com"),
 * @OA\Property( property="password", type="varchar", title="Password", example="demo1234"),
 * @OA\Property( property="roles", type="array", @OA\Items(type="integer", title="role_id", example="1")),
 * @OA\Property( property="status", type="bool", title="status", example="true"),
 */
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required','unique:users,email','email'],
            'status' => ['required'],
            'email_verified_at' => ['sometimes'],
            'password' => ['required'],
            'roles' => ['sometimes'],
            'roles.*' => ['exists:App\Models\Role,id'],
        ];
    }
}
