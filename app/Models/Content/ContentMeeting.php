<?php

namespace App\Models\Content;

use App\Models\HasTranslation;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class ContentMeeting extends Model
{
    const TYPE = 'meeting';

    use HasFactory, HasTranslation;

    protected $fillable = [
        'sort',
        'start_at',
        'finish_at',
    ];

    public function lessons(): MorphToMany
    {
        return $this->morphToMany(Lesson::class, 'contentable');
    }
}
