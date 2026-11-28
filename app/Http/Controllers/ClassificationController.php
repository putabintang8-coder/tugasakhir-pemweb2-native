<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClassificationRequest;
use App\Models\{Classification, RetentionSchedule};
use App\Services\MasterData;

class ClassificationController
{
    public function index()
    {
        return view('master.index', [
            'section' => 'classification',
            'branches' => Classification::with('retentionSchedule')->orderBy('code')->get()->groupBy('parent_id'),
        ]);
    }

    public function create()
    {
        return $this->form(new Classification);
    }

    public function edit(Classification $classification)
    {
        return $this->form($classification);
    }

    private function form(Classification $record)
    {
        return view('master.form', [
            'section' => 'classification',
            'record' => $record,
            'parents' => Classification::orderBy('code')->get(),
            'schedules' => RetentionSchedule::orderBy('name')->get(),
        ]);
    }

    public function store(ClassificationRequest $request, MasterData $master)
    {
        $master->save(new Classification, $request->validated());
        return to_route('classification')->with('status', 'Klasifikasi berhasil ditambahkan.');
    }

    public function update(ClassificationRequest $request, Classification $classification, MasterData $master)
    {
        $master->save($classification, $request->validated());
        return to_route('classification')->with('status', 'Perubahan berhasil disimpan.');
    }

    public function destroy(Classification $classification, MasterData $master)
    {
        $master->delete($classification);
        return to_route('classification')->with('status', 'Klasifikasi berhasil dihapus.');
    }
}
