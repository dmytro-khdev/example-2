<?php

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    public function definition(): array
    {
        return [
            'sort' => 0,
            'status' => true,
        ];
    }

    public function configure(): QuizFactory
    {
        return $this->afterCreating(function (Quiz $quiz) {
            $quiz->translations()->create([
                'language' => 'en',
                'name' => 'Вікторина #' . $quiz->id,
                'description' => $this->faker->realText(255),
            ]);
            $quiz->translations()->create([
                'language' => 'ua',
                'name' => 'Quiz #' . $quiz->id,
                'description' => $this->faker->realText(255),
            ]);
        });
    }
}
