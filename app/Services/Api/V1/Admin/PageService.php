<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\PageRepository;

class PageService
{
    public function __construct(private readonly PageRepository $pageRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->pageRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->pageRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        $page = $this->pageRepository->create($data);

        $page->syncMedia($data['image'] ?? null, 'image');
        $page->syncMedia($data['banner'] ?? null, 'banner');

        return $page;
    }

    public function update(array $data, int $id): mixed
    {
        $page = $this->pageRepository->update($data, $id);

        $page->syncMedia($data['image'] ?? null, 'image');
        $page->syncMedia($data['banner'] ?? null, 'banner');

        return $page;
    }

    public function destroy(int $id): mixed
    {
        return $this->pageRepository->delete($id);
    }
}
