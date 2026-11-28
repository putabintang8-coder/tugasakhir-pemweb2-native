<?php

namespace Database\Factories;

use App\Models\Archive;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'archive_id' => Archive::factory()->state(['archive_type' => 'fisik']),
            'borrower_id' => User::factory(),
            'purpose' => fake()->sentence(),
            'requested_at' => now(),
            'due_date' => today()->addWeek(),
            'status' => 'diajukan',
        ];
    }
}
