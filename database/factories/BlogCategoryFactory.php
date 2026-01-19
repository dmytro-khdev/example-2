<?php

namespace Database\Factories;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogCategoryFactory extends Factory
{
    protected $model = BlogCategory::class;

    public function definition()
    {
        return [
            'parent_id' => null,
            'sort' => 11,
            'status' => true,
            'url' => 'Url',
        ];
    }

    public function configure(): BlogCategoryFactory
    {
        return $this->afterCreating(function (BlogCategory $blogCategory) {
            $blogCategory->translations()->create([
            'language' => 'ua',
            'name' => 'Категорія блогу #'.$blogCategory->id,
            'meta_title' => $this->faker->realText(30),
            'meta_description' => $this->faker->realText(100),
            'short_description' => $this->faker->realText(100),
            'description' => $this->faker->realText(),
        ]);

            $blogCategory->translations()->create([
                'language' => 'en',
                'name' => 'Blog Category #'.$blogCategory->id,
                'meta_title' => $this->faker->realText(30),
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);
        });
    }
}
