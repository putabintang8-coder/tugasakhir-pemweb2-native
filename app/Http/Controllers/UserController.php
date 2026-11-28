<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\{Role, Unit, User};
use App\Services\MasterData;

class UserController
{
    public function index()
    {
        return view('master.index', [
            'section' => 'accounts',
            'items' => User::with('role', 'unit')->orderBy('name')->orderBy('id')->paginate(20),
        ]);
    }

    public function create()
    {
        return $this->form(new User);
    }

    public function edit(User $user)
    {
        return $this->form($user);
    }

    private function form(User $record)
    {
        return view('master.form', [
            'section' => 'accounts',
            'record' => $record,
            'roles' => Role::orderBy('name')->get(),
            'units' => Unit::orderBy('code')->get(),
        ]);
    }

    public function store(UserRequest $request, MasterData $master)
    {
        $master->save(new User, $request->accountValues());
        return to_route('accounts')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function update(UserRequest $request, User $user, MasterData $master)
    {
        $master->save($user, $request->accountValues());
        return to_route('accounts')->with('status', 'Perubahan berhasil disimpan.');
    }

    public function destroy(User $user, MasterData $master)
    {
        $master->delete($user);
        return to_route('accounts')->with('status', 'Pengguna berhasil dihapus.');
    }
}
