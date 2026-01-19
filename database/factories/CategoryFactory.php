<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        return [
            'parent_id' => null,
            'url' => 'category-course-url',
            'sort' => 0,
            'status' => true,
        ];
    }

    public function configure(): CategoryFactory
    {
        return $this->afterCreating(function (Category $category) {
            $category->translations()->create([
                'language' => 'ua',
                'name' => 'Категорія #' . $category->id,
                'meta_title' => $this->faker->realText(30),
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);

            $category->translations()->create([
                'language' => 'en',
                'name' => 'Category #' . $category->id,
                'meta_title' => $this->faker->realText(100),
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(100),
            ]);
        });
    }
}
