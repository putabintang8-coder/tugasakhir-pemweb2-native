<?php

namespace Database\Factories;

use App\Models\Archive;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArchiveTagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'archive_id' => Archive::factory(),
            'tag_id' => Tag::factory(),
        ];
    }
}
