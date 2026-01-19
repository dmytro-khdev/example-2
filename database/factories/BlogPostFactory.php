<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogPostFactory extends Factory
{
    protected $model = BlogPost::class;

    public function definition()
    {
        return [
            'blog_category_id' => null,
            'sort' => 11,
            'status' => true,
            'url' => 'Url',
        ];
    }

    public function configure(): BlogPostFactory
    {
        return $this->afterCreating(function (BlogPost $blogPosts) {
            $blogPosts->translations()->create([
                'language' => 'ua',
                'name' => 'Допис у блозі #' . $blogPosts->id,
                'meta_title' => $this->faker->realText(30),
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);

            $blogPosts->translations()->create([
                'language' => 'en',
                'name' => 'Blog Post #' . $blogPosts->id,
                'meta_title' => $this->faker->realText(30),
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);
        });
    }
}
