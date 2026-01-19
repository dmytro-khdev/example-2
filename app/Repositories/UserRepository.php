<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = User::class;

        $this->filters = ['status'];
        $this->sorts = [];
    }

    public function create(array $data): mixed
    {
        $user = $this->model::create($data);

        if (isset($data['roles'])) {
            $user->roles()->sync($data['roles']);
        }

        return $user;
    }

    public function update(array $data, int $id): mixed
    {
        $user = $this->model::whereId($id)->first();
        $user->update($data);

        if (isset($data['roles'])) {
            $user->roles()->sync($data['roles']);
        }

        return $user;
    }

    public function getUserWithAllRelations(int $id): mixed
    {
        return $this->model::whereId($id)->with('roles.permissions')->first();
    }

    /**
     * Probably this isn't the best approach
     */
    public function getUserByCriteria(array $criteria): mixed
    {
        return $this->model::where($criteria)->first();
    }
}
