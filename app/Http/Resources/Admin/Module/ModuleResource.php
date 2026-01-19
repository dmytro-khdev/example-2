<?php

namespace App\Http\Resources\Admin\Module;

use Illuminate\Http\Resources\Json\JsonResource;

class ModuleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'translations' => $this->translations,
            'courses' => $this->courses->map(function ($entity) {
                return [
                    'id' => $entity->id,
                    'translations' => $entity->translations,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
