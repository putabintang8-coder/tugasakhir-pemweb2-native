<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RetentionSchedule extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'active_years', 'inactive_years', 'final_disposition', 'notes'];

    public function classifications(): HasMany
    {
        return $this->hasMany(Classification::class, 'retention_schedule_id');
    }
}
