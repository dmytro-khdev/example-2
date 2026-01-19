<?php

namespace App\Models;

use App\Models\Question\QuestionRelations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Quiz extends Model
{
    use HasFactory, QuestionRelations, HasTranslation;

    protected $fillable = [
        'sort',
        'status'
    ];

    protected $casts = [
        'sort' => 'integer',
        'status' => 'boolean'
    ];

    protected array $translationFillable = [
        'language',
        'quiz_id',
        'name',
        'description',
    ];

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class);
    }

    public function learningProgress(): MorphMany
    {
        return $this->morphMany(LearningProgress::class, 'learnable');
    }
}
