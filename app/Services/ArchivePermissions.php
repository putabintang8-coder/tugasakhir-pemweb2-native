<?php

namespace App\Services;

use App\Models\Archive;
use Illuminate\Support\Facades\{DB, Gate};

class ArchivePermissions
{
    public function assign(Archive $archive, array $values): void
    {
        DB::transaction(function () use ($archive, $values) {
            $archive = $this->lockArchive($archive);
            $target = ['unit_id' => $values['unit_id'] ?? null, 'user_id' => $values['user_id'] ?? null];
            $existing = $archive->accessGrants()->where($target)->orderBy('id')->get();
            if ($existing->count() === 1 && $existing->first()->permission === $values['permission']) {
                return;
            }

            $previous = $existing->pluck('permission')->all();
            $archive->accessGrants()->where($target)->delete();
            $archive->accessGrants()->create($target + ['permission' => $values['permission']]);
            $this->record($archive, $target, $previous, $values['permission']);
        }, 3);
    }

    public function revoke(Archive $archive, int $grantId): void
    {
        DB::transaction(function () use ($archive, $grantId) {
            $archive = $this->lockArchive($archive);
            $grant = $archive->accessGrants()->findOrFail($grantId);
            $this->record($archive, $grant->only('unit_id', 'user_id'), [$grant->permission], null);
            $grant->delete();
        }, 3);
    }

    private function lockArchive(Archive $archive): Archive
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('UPDATE archive_access SET id = id WHERE 0');
        }
        $locked = Archive::lockForUpdate()->findOrFail($archive->id);
        Gate::authorize('manageAccess', $locked);
        return $locked;
    }

    private function record(Archive $archive, array $target, array $previous, ?string $permission): void
    {
        $archive->recordActivity('permission_change', auth()->user(), $target + [
            'previous' => $previous, 'permission' => $permission,
        ]);
    }
}
