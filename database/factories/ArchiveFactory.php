<?php

namespace Database\Factories;

use App\Models\Classification;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArchiveFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference_number' => fake()->unique()->bothify('K/U/2026/####'),
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'classification_id' => Classification::factory(),
            'unit_id' => Unit::factory(),
            'created_by' => User::factory(),
            'archive_type' => 'digital',
            'confidentiality' => 'internal',
            'archive_date' => today(),
            'status' => 'aktif',
        ];
    }
}
