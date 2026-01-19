<?php

namespace App\Services\Api\V1\Student;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;

class SettingService
{
    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function get(): mixed
    {
        if (Auth::id()) {
            return $this->userRepository->getUserWithAllRelations(Auth::id());
        }

        return null;
    }

    public function update(array $data): mixed
    {
        if (Auth::id()) {
            $student = $this->userRepository->update($data, Auth::id());
            $student->syncMedia($data['avatar'] ?? null, 'avatar');

            return $student;
        }

        return null;
    }
}
