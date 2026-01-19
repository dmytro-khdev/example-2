<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Permission;

class PermissionRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Permission::class;

        $this->filters = [];
    }

    public function getPermissionsByUserId(int $userId): mixed
    {
        return Permission::whereHas('roles.users', function ($query) use ($userId) {
            $query->where('id', $userId);
        })->get();
    }
}
