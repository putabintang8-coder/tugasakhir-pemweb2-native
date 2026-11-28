<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function archives(): BelongsToMany
    {
        return $this->belongsToMany(Archive::class, 'archive_tags')->using(ArchiveTag::class)->withTimestamps();
    }
}
