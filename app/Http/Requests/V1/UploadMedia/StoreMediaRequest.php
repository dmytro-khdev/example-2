<?php

namespace App\Http\Requests\V1\UploadMedia;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Store Token request",
 *      description="Store Token request body data",
 *      type="object",
 *      required={"file"}
 * ),
 * @OA\Property(
 *      description="file to upload",
 *      property="file",
 *      type="file",
 *      format="binary",
 * ),
 */
class StoreMediaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => 'required'
        ];
    }
}
