<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\RoleRepository;

class RoleService
{
    public function __construct(private readonly RoleRepository $roleRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->roleRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->roleRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->roleRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->roleRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->roleRepository->delete($id);
    }
}
