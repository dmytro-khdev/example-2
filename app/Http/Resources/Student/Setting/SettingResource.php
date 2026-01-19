<?php

namespace App\Http\Resources\Student\Setting;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'avatar' => $this->getMedia('avatar')->first(),
        ];
    }
}
