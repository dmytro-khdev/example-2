<?php

namespace App\Services\Api\V1\Admin;

use App\Helpers\DynamicResourceHelper;
use App\Repositories\ContentRepository;
use Exception;

class ContentService
{
    public function __construct(private readonly ContentRepository $contentRepository)
    {
    }

    /**
     * @throws Exception
     */
    public function store(array $data): mixed
    {
        return DynamicResourceHelper::getContentAdminResource($data['type'], $this->contentRepository->create($data));
    }

    public function update(array $data, int $id): mixed
    {
        return DynamicResourceHelper::getContentAdminResource($data['type'], $this->contentRepository->update($data, $id));
    }

    public function destroy(array $data, int $id): mixed
    {
        return $this->contentRepository->deleteContent($data, $id);
    }
}
