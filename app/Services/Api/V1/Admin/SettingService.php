<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\SettingRepository;

class SettingService
{
    public function __construct(private readonly SettingRepository $settingRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->settingRepository->getAll($params);
    }

    public function store(array $data): mixed
    {
        return $this->settingRepository->create($data);
    }
}
