<?php

namespace App\Http\Controllers;

use App\Services\ArchiveReport;

class ReportController
{
    public function index(ArchiveReport $report)
    {
        return view('operations.report', ['rows'=>$report->rows(auth()->user())]);
    }

    public function export(string $format, ArchiveReport $report)
    {
        $rows = $report->rows(auth()->user());
        $pdf = $format === 'pdf';
        return response($pdf ? $report->pdf($rows) : $report->spreadsheet($rows), 200, [
            'Content-Type'=>$pdf ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition'=>'attachment; filename="laporan-arsip-'.now('Asia/Jakarta')->toDateString().'.'.$format.'"',
            'Cache-Control'=>'private, no-store',
        ]);
    }
}
