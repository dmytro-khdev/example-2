<?php

namespace App\Repositories;

use App\Models\Page;

class PageRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Page::class;

        $this->filters = ['status'];
        $this->sorts = [];
    }

    public function create(array $data): mixed
    {
        $page = $this->model::create($data);

        if (isset($data['translations'])) {
            $this->updateTranslations($page, $data['translations']);
        }

        return $page;
    }

    public function update(array $data, int $id): mixed
    {
        $page = $this->model::where('id', $id)->first();
        $page->update($data);

        if (isset($data['translations'])) {
            $this->updateTranslations($page, $data['translations']);
        }

        return $page;
    }

    private function updateTranslations(Page $page, array $translations): void
    {
        $page->translations()->delete();

        foreach ($translations as $translation) {
            $page->translations()->create($translation);
        }
    }
}
