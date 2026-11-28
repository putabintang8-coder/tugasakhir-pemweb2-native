<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    public const TRANSITIONS = [
        'diajukan' => ['disetujui', 'ditolak'], 'disetujui' => ['dipinjam','ditolak'],
        'dipinjam' => ['dikembalikan'], 'terlambat' => ['dikembalikan'],
    ];

    protected $fillable = ['archive_id', 'borrower_id', 'approved_by', 'purpose', 'requested_at', 'due_date', 'returned_at', 'status'];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'due_date' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(Archive::class, 'archive_id');
    }

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
