<?php

namespace App\Repositories;

use App\Models\Role;

class RoleRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Role::class;

        $this->filters = [];
    }

    public function create(array $data): mixed
    {
        $role = $this->model::create($data);

        if (isset($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return $role;
    }

    public function update(array $data, int $id): mixed
    {
        $role = $this->model::whereId($id)->first();
        $role->update($data);

        if (isset($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return $role;
    }
}
