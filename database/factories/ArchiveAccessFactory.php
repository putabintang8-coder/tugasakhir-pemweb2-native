<?php

namespace Database\Factories;

use App\Models\Archive;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArchiveAccessFactory extends Factory
{
    public function definition(): array
    {
        return [
            'archive_id' => Archive::factory(),
            'user_id' => User::factory(),
            'permission' => 'view',
        ];
    }
}
