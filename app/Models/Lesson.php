<?php

namespace App\Models;

use App\Models\Content\ContentRelations;
use App\Traits\MediaAbilityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Lesson extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, MediaAbilityTrait, ContentRelations, HasTranslation;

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
        'lesson_id',
        'name',
        'short_description',
        'description',
    ];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('image')->nonQueued();
        $this->addMediaConversion('banner')->nonQueued();
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class);
    }

    public function learningProgress(): MorphMany
    {
        return $this->morphMany(LearningProgress::class, 'learnable');
    }
}
