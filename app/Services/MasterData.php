<?php

namespace App\Services;

use App\Models\{AuditLog, Classification, Role, Unit, User};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\{DB, Password};
use Illuminate\Validation\ValidationException;

class MasterData
{
    public function save(Model $record, array $values): void
    {
        $this->change($record, $values);
    }

    public function delete(Model $record): void
    {
        $this->change($record, null);
    }

    private function change(Model $record, ?array $values): void
    {
        try {
            DB::transaction(function () use ($record, $values) {
                if ($record instanceof User) {
                    // Serialize account changes before checking the remaining administrators.
                    $adminId = Role::where('name', 'super_admin')->lockForUpdate()->firstOrFail()->id;
                }
                if (($record instanceof Unit || $record instanceof Classification) && isset($values['parent_id']) && $record->exists) {
                    $this->checkParent($record, (int) $values['parent_id']);
                }
                if ($record->exists) {
                    $record = $record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
                } else {
                    $record = $record->newInstance();
                }
                $action = $values === null ? 'delete' : ($record->exists ? 'update' : 'create');
                if ($record instanceof User && $record->exists && ($values === null || $record->email !== $values['email'] || isset($values['password_hash']))) {
                    Password::deleteToken($record);
                }
                $accessFields = ['role_id', 'unit_id', 'is_active'];
                $previousAccess = $record instanceof User ? $record->only($accessFields) : [];
                if ($values === null) {
                    $record->delete();
                } else {
                    $record->fill($values)->save();
                }
                if ($record instanceof User && !User::where('role_id', $adminId)->where('is_active', true)->exists()) {
                    throw ValidationException::withMessages(['role_id' => 'Instansi harus memiliki setidaknya satu Super Admin aktif.']);
                }
                $metadata = ['table' => $record->getTable(), 'id' => $record->getKey()];
                if ($record instanceof User && $action === 'update' && $record->wasChanged($accessFields)) {
                    $metadata['previous_access'] = $previousAccess;
                    $metadata['current_access'] = $record->only($accessFields);
                }
                AuditLog::create([
                    'user_id' => auth()->id(), 'action' => $action, 'ip_address' => request()->ip(),
                    'metadata' => $metadata,
                ]);
            }, 3);
        } catch (QueryException $error) {
            // MySQL and SQLite report constraint conflicts under SQLSTATE 23000.
            if ((string) $error->getCode() !== '23000') {
                throw $error;
            }
            throw ValidationException::withMessages(['record' => $values === null
                ? 'Data masih digunakan. Lepaskan relasinya terlebih dahulu. Akun yang memiliki riwayat dapat dinonaktifkan.'
                : 'Data terkait berubah atau nilai unik sudah digunakan. Periksa isian Anda.']);
        }
    }

    private function checkParent(Model $record, int $parentId): void
    {
        $parents = $record->newQuery()->orderBy('id')->lockForUpdate()->pluck('parent_id', 'id');
        $seen = [$record->getKey() => true];
        while ($parentId) {
            if (isset($seen[$parentId])) {
                throw ValidationException::withMessages(['parent_id' => 'Induk tidak boleh berupa data ini sendiri atau turunannya.']);
            }
            $seen[$parentId] = true;
            $parentId = (int) $parents->get($parentId);
        }
    }
}
