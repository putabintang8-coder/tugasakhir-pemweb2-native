<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitRequest;
use App\Models\Unit;
use App\Services\MasterData;

class UnitController
{
    public function index()
    {
        return view('master.index', [
            'section' => 'organization',
            'items' => Unit::with('parent')->orderBy('code')->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new Unit);
    }

    public function edit(Unit $unit)
    {
        return $this->form($unit);
    }

    private function form(Unit $record)
    {
        return view('master.form', [
            'section' => 'organization',
            'record' => $record,
            'parents' => Unit::orderBy('code')->get(),
        ]);
    }

    public function store(UnitRequest $request, MasterData $master)
    {
        $master->save(new Unit, $request->validated());
        return to_route('organization')->with('status', 'Unit kerja berhasil ditambahkan.');
    }

    public function update(UnitRequest $request, Unit $unit, MasterData $master)
    {
        $master->save($unit, $request->validated());
        return to_route('organization')->with('status', 'Perubahan berhasil disimpan.');
    }

    public function destroy(Unit $unit, MasterData $master)
    {
        $master->delete($unit);
        return to_route('organization')->with('status', 'Unit kerja berhasil dihapus.');
    }
}
