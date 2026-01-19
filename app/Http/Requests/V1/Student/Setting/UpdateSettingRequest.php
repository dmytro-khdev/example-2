<?php

namespace App\Http\Requests\V1\Student\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *      title="Product request",
 *      description="Product request body data",
 *      type="object",
 *      required={"name", "email"}
 * ),
 * @OA\Property( property="name", type="varchar", title="Name", example="Name"),
 * @OA\Property( property="email", type="varchar", title="Email", example="email@gmail.com"),
 * @OA\Property( property="image", type="object", @OA\Property(property="id", type="integer", example="null"),),
 * @OA\Property( property="password", type="varchar", title="Password", example="demo1234"),
 * @OA\Property( property="password_confirm", type="varchar", title="Password", example="demo1234"),
 */
class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required', 'email', Rule::unique('users')->ignore(Auth::id())],
            'avatar' => ['sometimes'],
            'password' => ['sometimes'],
            'password_confirm' => ['sometimes', 'same:password'],
        ];
    }

    protected function prepareForValidation()
    {
        if (!$this->filled('password')) {
            $this->request->remove('password_confirm');
        }
    }
}
