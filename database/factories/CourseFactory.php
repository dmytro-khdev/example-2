<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition()
    {
        return [
            'url' => 'course-url',
            'sort' => 0,
            'status' => true,
        ];
    }

    public function configure(): CourseFactory
    {
        return $this->afterCreating(function (Course $course) {
            $course->translations()->create([
                'language' => 'ua',
                'name' => 'Курс #' . $course->id,
                'meta_title' => 'Курс #' . $course->id,
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);

            $course->translations()->create([
                'language' => 'en',
                'name' => 'Course #' . $course->id,
                'meta_title' => 'Course #' . $course->id,
                'meta_description' => $this->faker->realText(100),
                'short_description' => $this->faker->realText(100),
                'description' => $this->faker->realText(),
            ]);
        });
    }
}
