<?php

namespace App\Http\Controllers;

use App\Http\Requests\RetentionScheduleRequest;
use App\Models\RetentionSchedule;
use App\Services\MasterData;

class RetentionScheduleController
{
    public function index()
    {
        return view('master.index', [
            'section' => 'retention',
            'items' => RetentionSchedule::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new RetentionSchedule);
    }

    public function edit(RetentionSchedule $schedule)
    {
        return $this->form($schedule);
    }

    private function form(RetentionSchedule $record)
    {
        return view('master.form', [
            'section' => 'retention',
            'record' => $record,
        ]);
    }

    public function store(RetentionScheduleRequest $request, MasterData $master)
    {
        $master->save(new RetentionSchedule, $request->validated());
        return to_route('retention')->with('status', 'Jadwal retensi berhasil ditambahkan.');
    }

    public function update(RetentionScheduleRequest $request, RetentionSchedule $schedule, MasterData $master)
    {
        $master->save($schedule, $request->validated());
        return to_route('retention')->with('status', 'Perubahan berhasil disimpan.');
    }

    public function destroy(RetentionSchedule $schedule, MasterData $master)
    {
        $master->delete($schedule);
        return to_route('retention')->with('status', 'Jadwal retensi berhasil dihapus.');
    }
}
