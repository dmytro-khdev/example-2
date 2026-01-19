<?php

namespace App\Models;

use App\Traits\MediaAbilityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Course extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, MediaAbilityTrait, HasTranslation;

    protected $fillable = [
        'url',
        'sort',
        'status'
    ];

    protected $casts = [
        'sort' => 'integer',
        'status' => 'boolean'
    ];

    protected array $translationFillable = [
        'language',
        'course_id',
        'name',
        'meta_title',
        'meta_description',
        'short_description',
        'description',
    ];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('image')->nonQueued();
        $this->addMediaConversion('banner')->nonQueued();
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class);
    }

    public function purchases(): MorphMany
    {
        return $this->morphMany(Purchase::class, 'purchasable');
    }
}
