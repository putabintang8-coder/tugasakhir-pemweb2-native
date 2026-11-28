<?php

namespace Database\Factories;

use App\Models\Archive;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArchiveFileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'archive_id' => Archive::factory(),
            'version_no' => 1,
            'file_name' => 'surat.pdf',
            'storage_path' => (string) Str::uuid(),
            'mime_type' => 'application/pdf',
            'size_bytes' => 1024,
            'checksum_sha256' => hash('sha256', 'contoh'),
            'is_current' => true,
            'uploaded_by' => User::factory(),
            'uploaded_at' => now(),
        ];
    }
}
