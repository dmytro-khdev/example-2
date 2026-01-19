<?php

namespace App\Services\Api\V1;

use App\Repositories\ModuleRepository;

final class ModuleService
{
    public function __construct(
        private readonly ModuleRepository $courseModuleRepository
    )
    {
    }

    public function getAll(array $params = []): mixed
    {
        $params['sort'] = 'sort';
        $params['status'] = true;

        return $this->courseModuleRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
        return $this->courseModuleRepository->getById($id);
    }
}
