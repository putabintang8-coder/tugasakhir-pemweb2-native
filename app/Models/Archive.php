<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Archive extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['reference_number', 'title', 'description', 'classification_id', 'unit_id', 'created_by', 'archive_type', 'confidentiality', 'archive_date', 'status', 'retention_end_date', 'physical_location'];

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (!$user->is_active) {
            return $query->whereRaw('1 = 0');
        }
        if ($user->role->name === 'arsiparis') {
            return $query;
        }
        return $query->where(function (Builder $access) use ($user) {
            $access->where('confidentiality', 'publik')
                ->orWhere(function (Builder $internal) use ($user) {
                    $internal->where('confidentiality', 'internal');
                    if ($user->role->name !== 'pimpinan') {
                        $internal->where('unit_id', $user->unit_id);
                    }
                })
                ->orWhere(fn (Builder $secret) => $secret->where('confidentiality', 'rahasia')
                    ->where(fn (Builder $allowed) => $allowed->where('created_by', $user->id)
                        ->orWhereHas('accessGrants', fn (Builder $grant) => $grant->forRecipient($user))));
        });
    }

    public function currentFile(): HasOne
    {
        return $this->hasOne(ArchiveFile::class)->where('is_current', true);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'archive_tags')->using(ArchiveTag::class)->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'archive_date' => 'date',
            'retention_end_date' => 'date',
        ];
    }

    public function classification(): BelongsTo
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ArchiveFile::class, 'archive_id');
    }

    public function accessGrants(): HasMany
    {
        return $this->hasMany(ArchiveAccess::class, 'archive_id');
    }

    public function hasOpenLoan(): bool
    {
        return $this->loans()->whereIn('status', ['diajukan', 'disetujui', 'dipinjam', 'terlambat'])->exists();
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'archive_id');
    }

    public function recordActivity(string $action, User $actor, array $metadata = []): void
    {
        $this->auditLogs()->create([
            'action' => $action, 'user_id' => $actor->id,
            'ip_address' => request()->ip(), 'metadata' => $metadata,
        ]);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'archive_id');
    }
}
