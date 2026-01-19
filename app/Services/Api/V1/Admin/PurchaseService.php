<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\PurchaseRepository;

class PurchaseService
{
    public function __construct(private readonly PurchaseRepository $purchaseRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->purchaseRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
        return $this->purchaseRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->purchaseRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->purchaseRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->purchaseRepository->delete($id);
    }

}
