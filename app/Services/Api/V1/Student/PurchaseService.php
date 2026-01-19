<?php

namespace App\Services\Api\V1\Student;

use App\Repositories\PurchaseRepository;
use Illuminate\Support\Facades\Auth;

class PurchaseService
{
    public function __construct(private readonly PurchaseRepository $purchaseRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->purchaseRepository->getAllByUserId($params, Auth::id());
    }

    public function show(int $id): mixed
    {
        return $this->purchaseRepository->getByIdAndUserId($id, Auth::id());
    }

    public function store(array $data): mixed
    {
        $data['user_id'] = Auth::id();

        return $this->purchaseRepository->create($data);
    }
}
