<?php
namespace Arsip\Models;

enum MasterSection: string
{
    case Units = 'units';
    case Users = 'users';
    case Schedules = 'retention_schedules';
    case Classifications = 'classifications';

    public function menu(): array
    {
        return match ($this) {
            self::Units => ['href'=>'/direktori-unit','label'=>'Direktori unit','item'=>'unit kerja','icon'=>'organization'],
            self::Users => ['href'=>'/pengguna','label'=>'Pengguna','item'=>'pengguna','icon'=>'accounts'],
            self::Schedules => ['href'=>'/jadwal-retensi','label'=>'Jadwal retensi','item'=>'jadwal retensi','icon'=>'retention'],
            self::Classifications => ['href'=>'/referensi-klasifikasi','label'=>'Pohon klasifikasi','item'=>'klasifikasi','icon'=>'classification'],
        };
    }

    public function hierarchical(): bool
    {
        return $this === self::Units || $this === self::Classifications;
    }

    public const DISPOSITIONS = ['musnah'=>'Musnah','permanen'=>'Permanen','dinilai_kembali'=>'Dinilai kembali'];
}
