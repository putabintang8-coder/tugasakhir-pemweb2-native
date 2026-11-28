<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'role_id' => Role::factory(),
            'unit_id' => Unit::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password_hash' => Str::random(32),
            'is_active' => true,
        ];
    }
}
