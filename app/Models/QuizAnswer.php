<?php

namespace App\Models;

use App\Models\Question\QuestionCorrectChoice;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class QuizAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'answerable_id',
        'answerable_type',
        'answer',
        'is_correct',
        'is_checked'
    ];

    public function correctChoice(): MorphToMany
    {
        return $this->morphedByMany(QuestionCorrectChoice::class,
            'answerable',
            'quiz_answers',
            'answerable_id',
            'answerable_type'
        );
    }
}
