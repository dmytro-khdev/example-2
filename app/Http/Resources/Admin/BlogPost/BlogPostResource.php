<?php

namespace App\Http\Resources\Admin\BlogPost;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogPostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'blog_category_id' => $this->blog_category_id,
            'url' => $this->url,
            'sort' => $this->sort,
            'status' => (bool)$this->status,
            'image' => $this->getMedia('image')->first(),
            'banner' => $this->getMedia('banner')->first(),
            'translations' => $this->translations,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
