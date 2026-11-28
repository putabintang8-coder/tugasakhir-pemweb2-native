<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Http\Request;

class DashboardController
{
    public function __invoke(Request $request)
    {
        $visible = Archive::visibleTo($request->user());
        return view('dashboard', [
            'typeCounts' => (clone $visible)->selectRaw('archive_type, count(*) as total')->groupBy('archive_type')->pluck('total','archive_type'),
            'reviewCount' => $request->user()->can('disposition') ? app(\App\Services\ArchiveLifecycle::class)->proposals()->count() : 0,
            'archiveCount' => (clone $visible)->count(),
            'recent' => $visible->with('unit')->latest('created_at')->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
