<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController
{
    public function __invoke(Request $request)
    {
        $events = AuditLog::with(['user', 'archive' => fn ($archives) => $archives->withTrashed()->visibleTo($request->user())])
            ->orderByDesc('created_at')->orderByDesc('id')->paginate(20);
        return view('audit.index', compact('events'));
    }
}
