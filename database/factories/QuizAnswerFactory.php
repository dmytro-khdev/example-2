<?php

namespace Database\Factories;

use App\Models\QuizAnswer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class QuizAnswerFactory extends Factory
{
    protected $model = QuizAnswer::class;

    public function definition()
    {
        return [
            'answerable_id' => 'Answerable_id',
            'answerable_type' => 'Answerable_type',
            'answer' => 'Answer',
            'is_correct' => 'Is_correct',
            'is_checked' => 'Is_checked',
        ];
    }
}
