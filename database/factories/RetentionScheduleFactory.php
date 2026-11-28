<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RetentionScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Administrasi umum',
            'active_years' => 2,
            'inactive_years' => 3,
            'final_disposition' => 'musnah',
        ];
    }
}
