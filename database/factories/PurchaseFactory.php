<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition(): array
    {
        return [
            'user_id' => User::where(['email' => 'purchase@gmail.com'])->first() ?? User::factory()->create(['email' => 'purchase@gmail.com'])->id,
            'purchasable_id' => Course::factory()->create(['url' => 'url-for-purchase'])->id,
            'purchasable_type' => Course::class,
            'payment_method' => 'liqpay',
            'cost' => 100,
        ];
    }
}
