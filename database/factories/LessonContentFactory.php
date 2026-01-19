<?php

namespace Database\Factories;

use App\Models\Content;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class LessonContentFactory extends Factory
{
    protected $model = LessonContent::class;

    public function definition()
    {
        return [
            'lesson_id' => 'Lesson_id',
            'lesson_content_id' => 'Lesson_content_id',
            'lesson_content_type' => 'Lesson_content_type',
        ];
    }
}
