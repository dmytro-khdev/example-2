<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition()
    {
        return [
            'url' => 'test-url',
            'status' => true,
        ];
    }
}
