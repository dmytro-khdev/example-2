<?php

namespace App\Http\Resources\Admin\Page;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'status' => (bool)$this->status,
            'image' => $this->getMedia('image')->first(),
            'banner' => $this->getMedia('banner')->first(),
            'translations' => $this->translations,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
