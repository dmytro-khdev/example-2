<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition(): array
    {
        return [
            'sort' => 0,
            'status' => true,
        ];
    }

    public function configure(): ModuleFactory
    {
        return $this->afterCreating(function (Module $module) {
            $module->translations()->create([
                'language' => 'ua',
                'name' => 'Модуль #'.$module->id,
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);

            $module->translations()->create([
                'language' => 'en',
                'name' => 'Module #'.$module->id,
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);
        });
    }
}
