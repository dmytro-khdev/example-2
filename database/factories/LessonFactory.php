<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition()
    {
        return [
            'sort' => 0,
            'status' => true,
        ];
    }

    public function configure(): LessonFactory
    {
        return $this->afterCreating(function (Lesson $lesson) {
            $lesson->translations()->create([
                'language' => 'ua',
                'name' => 'Урок #' . $lesson->id,
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);

            $lesson->translations()->create([
                'language' => 'en',
                'name' => 'Lesson #' . $lesson->id,
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);
        });
    }
}
