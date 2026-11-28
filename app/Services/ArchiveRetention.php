<?php

namespace App\Services;

use App\Models\RetentionSchedule;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

class ArchiveRetention
{
    public function endDate(string $archiveDate, ?RetentionSchedule $schedule): ?string
    {
        if (!$schedule) {
            return null;
        }
        $start = CarbonImmutable::parse($archiveDate);
        $years = $schedule->active_years + $schedule->inactive_years;
        if ($years > 9999 - $start->year) {
            throw ValidationException::withMessages(['classification_id' => 'Jadwal ini menghasilkan tanggal akhir retensi di luar rentang basis data.']);
        }
        return $start->addYearsNoOverflow($years)->toDateString();
    }
}
