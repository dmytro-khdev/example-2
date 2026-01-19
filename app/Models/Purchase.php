<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'purchasable_id',
        'purchasable_type',
        'payment_method',
        'cost'
    ];

    const ENTITIES_FOR_PURCHASE = [
        'course' => Course::class,
//        'module' => Module::class,
    ];

    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }
}
