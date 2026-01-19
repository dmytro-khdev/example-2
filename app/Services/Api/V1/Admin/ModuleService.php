<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\ModuleRepository;

class ModuleService
{
    public function __construct(private readonly ModuleRepository $courseModuleRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->courseModuleRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->courseModuleRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->courseModuleRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->courseModuleRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->courseModuleRepository->delete($id);
    }
}
