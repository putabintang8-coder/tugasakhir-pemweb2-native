<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classification extends Model
{
    use HasFactory;

    protected $fillable = ['parent_id', 'retention_schedule_id', 'code', 'name'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Classification::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Classification::class, 'parent_id');
    }

    public function retentionSchedule(): BelongsTo
    {
        return $this->belongsTo(RetentionSchedule::class, 'retention_schedule_id');
    }

    public function archives(): HasMany
    {
        return $this->hasMany(Archive::class, 'classification_id');
    }
}
