<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        return [
            'name' => 'Name',
            'email' => 'test@test.com',
            'email_verified_at' => 'Email_verified_at',
            'password' => 'Password',
            'remember_token' => 'Remember_token',
        ];
    }
}
