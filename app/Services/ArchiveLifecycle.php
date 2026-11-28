<?php

namespace App\Services;

use App\Models\{Archive, Loan};
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\{DB, Gate};
use Illuminate\Validation\ValidationException;

class ArchiveLifecycle
{
    public function __construct(private ArchiveRetention $retention) {}

    public function proposals(): Builder
    {
        return Archive::where('status', 'inaktif')
            ->whereRaw('DATE(COALESCE(next_review_on, retention_end_date)) <= ?', [now('Asia/Jakarta')->toDateString()]);
    }

    private function locked(int $id, Closure $change, bool $skipMissing = false): void
    {
        DB::transaction(function () use ($id, $change, $skipMissing) {
            if (DB::getDriverName() === 'sqlite') {
                DB::statement('UPDATE archives SET id = id WHERE 0');
            }
            $query = Archive::lockForUpdate();
            $record = $skipMissing ? $query->find($id) : $query->findOrFail($id);
            if ($record) {
                $change($record);
            }
        }, 3);
    }

    public function daily(): void
    {
        $today = now('Asia/Jakarta')->toDateString();
        Archive::whereIn('status', ['aktif', 'inaktif'])->with('classification.retentionSchedule')
            ->chunkById(200, function ($records) use ($today) {
                foreach ($records as $record) {
                    if (!$this->retentionChanges($record, $today)) {
                        continue;
                    }
                    $this->locked($record->id, function (Archive $archive) use ($today) {
                        $changes = $this->retentionChanges($archive, $today);
                        if ($changes) {
                            $archive->update($changes);
                            $archive->auditLogs()->create(['action' => 'retention', 'metadata' => $changes]);
                        }
                    }, skipMissing: true);
                }
            });
        Loan::where('status', 'dipinjam')->whereDate('due_date', '<', $today)->select('id','archive_id')->chunkById(200, function ($loans) use ($today) {
            foreach ($loans as $loan) {
                $this->locked($loan->archive_id, function (Archive $archive) use ($loan, $today) {
                    if ($archive->loans()->whereKey($loan->id)->where('status','dipinjam')->whereDate('due_date','<',$today)->update(['status'=>'terlambat'])) {
                        $archive->auditLogs()->create(['action'=>'loan','metadata'=>['loan_id'=>$loan->id,'status'=>'terlambat']]);
                    }
                });
            }
        });
    }

    private function retentionChanges(Archive $archive, string $today): array
    {
        if (!in_array($archive->status, ['aktif', 'inaktif'], true)) {
            return [];
        }
        $schedule = $archive->classification->retentionSchedule;
        $end = $this->retention->endDate($archive->archive_date->toDateString(), $schedule);
        $changes = [];
        if ($end !== $archive->retention_end_date?->toDateString()) {
            $changes['retention_end_date'] = $end;
        }
        if ($archive->status === 'aktif' && $schedule && $archive->archive_date->copy()->addYearsNoOverflow($schedule->active_years)->toDateString() <= $today) {
            $changes['status'] = 'inaktif';
        }
        return $changes;
    }

    public function decide(Archive $record, array $data): void
    {
        $this->locked($record->id, function (Archive $archive) use ($data) {
            if ($this->retentionChanges($archive, now('Asia/Jakarta')->toDateString())) {
                throw ValidationException::withMessages(['decision'=>'Jadwal retensi telah berubah. Perbarui status retensi sebelum mengambil keputusan.']);
            }
            abort_unless($this->proposals()->whereKey($archive->id)->exists(), 409);
            if ($archive->hasOpenLoan()) {
                throw ValidationException::withMessages(['decision'=>'Selesaikan peminjaman sebelum menetapkan keputusan.']);
            }
            $review = $data['decision'] === 'dinilai_kembali';
            $archive->next_review_on = $review ? $data['next_review_on'] : null;
            $archive->status = $review ? 'inaktif' : $data['decision'];
            $archive->save();
            $archive->recordActivity('disposition', auth()->user(), $data);
        });
    }

    public function borrow(Archive $record, array $data): void
    {
        $this->locked($record->id, function (Archive $archive) use ($data) {
            Gate::authorize('borrow', $archive);
            if ($archive->hasOpenLoan()) {
                throw ValidationException::withMessages(['purpose'=>'Arsip ini sedang dalam proses peminjaman.']);
            }
            $loan = $archive->loans()->create($data + ['borrower_id'=>auth()->id(),'requested_at'=>now(),'status'=>'diajukan']);
            $archive->recordActivity('loan', auth()->user(), ['loan_id'=>$loan->id,'status'=>'diajukan']);
        });
    }

    public function transition(Loan $record, string $status): void
    {
        $this->locked($record->archive_id, function (Archive $archive) use ($record, $status) {
            $loan = $archive->loans()->lockForUpdate()->findOrFail($record->id);
            if (!in_array($status, Loan::TRANSITIONS[$loan->status] ?? [], true)) {
                throw ValidationException::withMessages(['status'=>'Tindakan tidak sesuai dengan status peminjaman saat ini.']);
            }
            if ($loan->status === 'diajukan') {
                $loan->approved_by = auth()->id();
            }
            if ($status === 'dikembalikan') {
                $loan->returned_at = now();
            }
            $loan->status = $status;
            $loan->save();
            $archive->recordActivity('loan', auth()->user(), ['loan_id'=>$loan->id,'status'=>$status]);
        });
    }
}
