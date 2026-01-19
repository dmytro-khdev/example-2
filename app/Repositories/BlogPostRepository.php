<?php

namespace App\Repositories;

use App\Models\BlogPost;

class BlogPostRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = BlogPost::class;

        $this->filters = ['name', 'status'];
        $this->sorts = ['sort'];
    }

    public function create(array $data): mixed
    {
        $blogPost = $this->model::create($data);

        if (isset($data['translations'])) {
            $this->updateTranslations($blogPost, $data['translations']);
        }

        return $blogPost;
    }

    public function update(array $data, int $id): mixed
    {
        $blogPost = $this->model::where('id', $id)->first();
        $blogPost->update($data);

        if (isset($data['translations'])) {
            $this->updateTranslations($blogPost, $data['translations']);
        }

        return $blogPost;
    }

    private function updateTranslations(BlogPost $blogPost, array $translations): void
    {
        $blogPost->translations()->delete();

        foreach ($translations as $translation) {
            $blogPost->translations()->create($translation);
        }
    }
}
