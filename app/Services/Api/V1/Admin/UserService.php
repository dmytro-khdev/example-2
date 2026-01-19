<?php

namespace App\Services\Api\V1\Admin;

use App\Exceptions\ValidationException;
use App\Repositories\UserRepository;

class UserService
{
    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->userRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->userRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->userRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->userRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->userRepository->delete($id);
    }
}
