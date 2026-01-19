<?php

namespace App\Http\Resources\Module;

use App\Helpers\TranslationHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class ModuleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            ...TranslationHelper::getTranslation($this->resource,$request->header('Accept-Language') ?? config('app.locale'))
        ];
    }
}
