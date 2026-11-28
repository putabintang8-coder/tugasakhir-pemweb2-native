<?php

namespace App\Services;

use App\Models\{Archive, Classification, Unit, User};
use App\Rules\ArchiveDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB, Gate, Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Closure;
use Throwable;

class ArchiveWriter
{
    public function __construct(private ArchiveRetention $retention) {}

    public function save(?Archive $original, array $values, ?UploadedFile $upload, User $actor): Archive
    {
        $path = null;
        try {
            $file = null;
            if ($upload) {
                $path = 'archives/'.Str::uuid();
                if (!$upload->storeAs('archives', basename($path), ['visibility' => 'private'])) {
                    throw new \RuntimeException('Berkas gagal disimpan.');
                }
                $file = [
                    'file_name' => $upload->getClientOriginalName(), 'storage_path' => $path,
                    'mime_type' => (new ArchiveDocument)->mime($upload), 'size_bytes' => $upload->getSize(),
                    'checksum_sha256' => hash_file('sha256', $upload->getPathname()), 'is_current' => true,
                    'uploaded_by' => $actor->id, 'uploaded_at' => now(),
                ];
            }
            return $this->transaction(function () use ($original, $values, $file, $actor) {
                $classification = Classification::lockForUpdate()->findOrFail($values['classification_id']);
                $archive = $original ? Archive::lockForUpdate()->findOrFail($original->id) : new Archive;
                if ($original) {
                    Gate::forUser($actor)->authorize('update', $archive);
                } else {
                    $unit = Unit::findOrFail($values['unit_id']);
                    $prefix = $classification->code.'/'.$unit->code.'/'.substr($values['archive_date'], 0, 4).'/';
                    $archive->reference_number = $this->nextNumber($prefix);
                    $archive->created_by = $actor->id;
                    $archive->status = 'aktif';
                }
                $previousLevel = $archive->confidentiality;
                $archive->fill($values);
                if ($original && $archive->isDirty('archive_type') && $archive->hasOpenLoan()) {
                    throw ValidationException::withMessages(['archive_type' => 'Selesaikan peminjaman sebelum mengubah jenis arsip.']);
                }
                if ($archive->archive_type === 'digital') {
                    $archive->physical_location = null;
                }
                $archive->retention_end_date = $this->retention->endDate($values['archive_date'], $classification->retentionSchedule);
                $archive->save();

                $metadata = ['fields' => array_keys($archive->getChanges())];
                if ($file) {
                    $version = 1 + (int) $archive->files()->max('version_no');
                    $archive->files()->where('is_current', true)->update(['is_current' => false]);
                    $archive->files()->create($file + ['version_no' => $version]);
                    $metadata['version_no'] = $version;
                }
                if ($original && $previousLevel !== $archive->confidentiality) {
                    $metadata['previous_confidentiality'] = $previousLevel;
                    $metadata['confidentiality'] = $archive->confidentiality;
                }
                $archive->recordActivity($original ? 'update' : 'create', $actor, $metadata);
                return $archive;
            });
        } catch (Throwable $error) {
            if ($path !== null) {
                Storage::delete($path);
            }
            throw $error;
        }
    }

    private function transaction(Closure $write): mixed
    {
        return DB::transaction(function () use ($write) {
            if (DB::getDriverName() === 'sqlite') {
                // PDO SQLite on PHP 8.3 starts deferred transactions and ignores FOR UPDATE.
                // Acquire the writer lock before reading version or sequence numbers.
                DB::statement('UPDATE archives SET id = id WHERE 0');
            }
            return $write();
        }, 3);
    }

    private function nextNumber(string $prefix): string
    {
        // The classification lock serializes allocation. Include retired numbers after soft deletion.
        $last = Archive::withTrashed()->whereBetween('reference_number', [$prefix.'0000', $prefix.'9999'])
            ->whereRaw('substr(reference_number, 1, ?) = ? AND length(reference_number) = length(?)',
                [mb_strlen($prefix), $prefix, $prefix.'0000'])
            ->orderByDesc('reference_number')->lockForUpdate()->value('reference_number');
        $next = $last === null ? 1 : (int) substr($last, -4) + 1;
        if ($next > 9999) {
            throw ValidationException::withMessages(['archive_date' => 'Nomor urut klasifikasi dan unit untuk tahun ini sudah penuh.']);
        }
        return $prefix.sprintf('%04d', $next);
    }

    public function delete(Archive $archive, User $actor): void
    {
        $this->transaction(function () use ($archive, $actor) {
            $locked = Archive::lockForUpdate()->findOrFail($archive->id);
            if ($locked->hasOpenLoan()) {
                throw ValidationException::withMessages(['archive' => 'Selesaikan peminjaman sebelum menghapus arsip.']);
            }
            $locked->recordActivity('delete', $actor);
            $locked->delete();
        });
    }
}
