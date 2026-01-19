<?php

namespace App\Repositories;

use App\Models\QuizAnswer;

class QuizAnswerRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = QuizAnswer::class;

        $this->filters = [];
    }
}
