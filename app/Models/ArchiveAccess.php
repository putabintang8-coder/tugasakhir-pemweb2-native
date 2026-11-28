<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchiveAccess extends Model
{
    use HasFactory;

    protected $fillable = ['archive_id', 'user_id', 'unit_id', 'permission'];

    protected $table = 'archive_access';

    public function scopeForRecipient(Builder $query, User $user): Builder
    {
        return $query->where(fn (Builder $target) => $target->where('user_id', $user->id)->orWhere('unit_id', $user->unit_id));
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(Archive::class, 'archive_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
