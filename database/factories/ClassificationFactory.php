<?php

namespace Database\Factories;

use App\Models\RetentionSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'retention_schedule_id' => RetentionSchedule::factory(),
            'code' => fake()->unique()->bothify('K-######'),
            'name' => fake()->words(2, true),
        ];
    }
}
