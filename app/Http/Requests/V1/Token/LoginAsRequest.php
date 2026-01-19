<?php

namespace App\Http\Requests\V1\Token;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Store Token request",
 *      description="Store Token request body data",
 *      type="object",
 *      required={"id", "device_name"}
 * ),
 * @OA\Property(
 *     property="user_id",
 *     type="string",
 *     title="User Id",
 *     example=2,
 * )
 */
class LoginAsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:'.User::class.',id'],
        ];
    }
}
