<?php

namespace App\Repositories;

use App\Models\BlogCategory;

class BlogCategoryRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = BlogCategory::class;

        $this->filters = ['name', 'status'];
        $this->sorts = ['sort'];
    }

    public function create(array $data): mixed
    {
        $blogCategory = $this->model::create($data);

        if (isset($data['translations'])) {
            $this->updateTranslations($blogCategory, $data['translations']);
        }

        return $blogCategory;
    }

    public function update(array $data, int $id): mixed
    {
        $blogCategory = $this->model::where('id', $id)->first();
        $blogCategory->update($data);

        if (isset($data['translations'])) {
            $this->updateTranslations($blogCategory, $data['translations']);
        }

        return $blogCategory;
    }

    private function updateTranslations(BlogCategory $blogCategory, array $translations): void
    {
        $blogCategory->translations()->delete();

        foreach ($translations as $translation) {
            $blogCategory->translations()->create($translation);
        }
    }
}
