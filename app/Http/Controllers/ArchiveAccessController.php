<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArchiveAccessRequest;
use App\Models\{Archive, Unit, User};
use App\Services\ArchivePermissions;

class ArchiveAccessController
{
    public function index(Archive $archive)
    {
        $archive->recordActivity('view', auth()->user(), ['source' => 'access']);
        return view('archives.access', [
            'archive' => $archive, 'grants' => $archive->accessGrants()->with('user', 'unit')->orderBy('id')->get(),
            'users' => User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']),
            'units' => Unit::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(Archive $archive, ArchiveAccessRequest $request, ArchivePermissions $permissions)
    {
        $permissions->assign($archive, $request->validated());
        return to_route('archives.access', $archive)->with('status', 'Izin akses tersimpan.');
    }

    public function destroy(Archive $archive, int $grant, ArchivePermissions $permissions)
    {
        $permissions->revoke($archive, $grant);
        return to_route('archives.access', $archive)->with('status', 'Izin akses dicabut.');
    }
}
