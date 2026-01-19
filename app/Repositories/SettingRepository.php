<?php

namespace App\Repositories;

use App\Models\Setting;

class SettingRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = Setting::class;

        $this->filters = [];
    }

    public function getAll($params): mixed
    {
        return $this->addFilters($params)->applyFiltersToQuery($this->model::query())->get();
    }

    public function create(array $data): mixed
    {
        $this->model::whereNotNull('id')->delete();

        foreach ($data['settings'] as $setting) {
            $entity = $this->model::create($setting);

            if (isset($setting['translations']) && is_array($setting['translations'])) {
                foreach ($setting['translations'] as $translation) {
                    $entity->translations()->create($translation);
                }
            }
        }

        return $this->model::all();
    }
}
