<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LearningProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'learnable_id',
        'learnable_type',
        'score',
    ];

    public function learnable(): MorphTo
    {
        return $this->morphTo();
    }
}
