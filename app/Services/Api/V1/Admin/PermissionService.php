<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\PermissionRepository;

class PermissionService
{
    public function __construct(private readonly PermissionRepository $permissionRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->permissionRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->permissionRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->permissionRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->permissionRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->permissionRepository->delete($id);
    }
}
