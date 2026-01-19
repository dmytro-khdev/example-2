<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\BlogPostRepository;

class BlogPostService
{
    public function __construct(private readonly BlogPostRepository $blogPostRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->blogPostRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->blogPostRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        $blogPost = $this->blogPostRepository->create($data);

        $blogPost->syncMedia($data['image'] ?? null, 'image');
        $blogPost->syncMedia($data['banner'] ?? null, 'banner');

        return $blogPost;
    }

    public function update(array $data, int $id): mixed
    {
        $blogPost = $this->blogPostRepository->update($data, $id);

        $blogPost->syncMedia($data['image'] ?? null, 'image');
        $blogPost->syncMedia($data['banner'] ?? null, 'banner');

        return $blogPost;
    }

    public function destroy(int $id): mixed
    {
        return $this->blogPostRepository->delete($id);
    }
}
