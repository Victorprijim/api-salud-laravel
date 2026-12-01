<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= 'password123',
            'rol' => 'paciente',
            'peso' => fake()->randomFloat(2, 50, 100),
            'altura' => fake()->randomFloat(2, 1.50, 1.90),
            'alergias' => null,
        ];
    }
}
