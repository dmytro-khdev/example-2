<?php

namespace App\Repositories;

use App\Models\Course;
use App\Models\Module;
use App\Models\Purchase;

class PurchaseRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Purchase::class;

        $this->filters = [];
    }

    public function getByCourseIdsAndUserId(int $userId, array $courseIds): mixed
    {
        return $this->model::where([
            'user_id' => $userId,
            'purchasable_type' => Course::class,
        ])->whereIn('purchasable_id', $courseIds)
            ->first();
    }

    public function getByModuleIdsAndUserId(int $userId, array $moduleIds): mixed
    {
        return $this->model::where([
            'user_id' => $userId,
            'purchasable_type' => Module::class,
        ])->whereIn('purchasable_id', $moduleIds)
            ->first();
    }

    public function getAllByUserId($params, int $userId): mixed
    {
        return $this->addFilters($params)
            ->applyFiltersToQuery($this->model::where('user_id', $userId))
            ->paginate($this->getLimit());
    }

    public function getByIdAndUserId(int $id, int $userId): mixed
    {
        return $this->model::where('user_id', $userId)->find($id);
    }
}
