<?php

namespace Database\Factories\Content;

use App\Models\Content\ContentText;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContentTextFactory extends Factory
{
    protected $model = ContentText::class;

    public function definition()
    {
        return [
            'sort' => 0
        ];
    }

    public function configure(): ContentTextFactory
    {
        return $this->afterCreating(function (ContentText $content) {
            $content->translations()->create([
                'language' => 'ua',
                'name' => 'Зміст Текст #' . $content->id,
                'text' => $this->faker->realText(),
            ]);

            $content->translations()->create([
                'language' => 'en',
                'name' => 'Content Text #' . $content->id,
                'text' => $this->faker->realText(),
            ]);
        });
    }
}
