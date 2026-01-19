<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory, HasTranslation;

    protected $fillable = [
        'key',
        'value'
    ];

    protected $casts = [
        'value' => 'json'
    ];

    protected array $translationFillable = [
        'language',
        'value',
    ];

    protected array $translationCasts = [
        'value' => 'json'
    ];
}
