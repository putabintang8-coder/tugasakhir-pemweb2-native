<?php

namespace App\Policies;

use App\Models\{Archive, User};

class ArchivePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Archive $archive): bool
    {
        return Archive::visibleTo($user)->whereKey($archive)->exists();
    }

    public function assignUnit(User $user): bool
    {
        return $user->is_active && $user->role->name === 'arsiparis';
    }

    public function create(User $user): bool
    {
        return $this->assignUnit($user) || ($user->is_active && $user->role->name === 'staf');
    }

    public function update(User $user, Archive $archive): bool
    {
        if ($this->assignUnit($user)) {
            return true;
        }
        if (!$this->create($user) || $user->unit_id !== $archive->unit_id) {
            return false;
        }
        return $archive->confidentiality !== 'rahasia' || $archive->created_by === $user->id
            || $archive->accessGrants()->forRecipient($user)->where('permission', 'edit')->exists();
    }

    public function borrow(User $user, Archive $archive): bool
    {
        return $user->role->name === 'staf' && $archive->archive_type === 'fisik'
            && $archive->status !== 'musnah' && $this->view($user, $archive);
    }

    public function download(User $user, Archive $archive): bool
    {
        if (!$this->view($user, $archive)) {
            return false;
        }
        return $archive->confidentiality !== 'rahasia' || $this->assignUnit($user) || $archive->created_by === $user->id
            || $archive->accessGrants()->forRecipient($user)->whereIn('permission', ['download', 'edit'])->exists();
    }

    public function manageAccess(User $user, Archive $archive): bool
    {
        return $this->assignUnit($user) && $archive->confidentiality === 'rahasia';
    }

    public function delete(User $user, Archive $archive): bool
    {
        return $this->assignUnit($user);
    }
}
