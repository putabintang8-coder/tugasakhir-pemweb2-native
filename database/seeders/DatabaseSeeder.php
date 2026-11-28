<?php

namespace Database\Seeders;

use App\Models\{Classification, RetentionSchedule, Role, Unit, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('archive.seed_password');
        if (strlen((string) $password) < 12) {
            throw new RuntimeException('Isi SEED_ACCOUNT_PASSWORD dengan minimal 12 karakter.');
        }

        DB::transaction(function () use ($password) {
            $root = Unit::updateOrCreate(['code' => 'PST'], ['name' => 'Kantor Pusat']);
            $secretariat = Unit::updateOrCreate(['code' => 'SET'], ['name' => 'Sekretariat', 'parent_id' => $root->id]);
            $finance = Unit::updateOrCreate(['code' => 'KEU'], ['name' => 'Keuangan', 'parent_id' => $root->id]);
            $records = [
                ['ADM', 'Administrasi umum', 2, 3, 'musnah'],
                ['KEU', 'Pertanggungjawaban keuangan', 5, 5, 'dinilai_kembali'],
            ];
            foreach ($records as [$code, $name, $active, $inactive, $disposition]) {
                $schedule = RetentionSchedule::firstOrCreate(['name' => $name], [
                    'active_years' => $active, 'inactive_years' => $inactive, 'final_disposition' => $disposition,
                    'notes' => 'Contoh jadwal untuk demonstrasi.',
                ]);
                $parent = Classification::updateOrCreate(['code' => $code], ['name' => $name]);
                Classification::updateOrCreate(['code' => $code.'.01'], [
                    'name' => $code === 'ADM' ? 'Surat dinas' : 'Laporan keuangan',
                    'parent_id' => $parent->id, 'retention_schedule_id' => $schedule->id,
                ]);
            }
            foreach ([
                ['super_admin', 'Administrator Sistem', $root], ['arsiparis', 'Arsiparis', $secretariat],
                ['staf', 'Staf Keuangan', $finance], ['pimpinan', 'Pimpinan', $root],
            ] as [$key, $name, $unit]) {
                $role = Role::updateOrCreate(['name' => $key], ['description' => $name]);
                User::firstOrCreate(['email' => $key.'@arsip.test'], [
                    'name' => $name, 'password_hash' => $password, 'unit_id' => $unit->id, 'role_id' => $role->id,
                ]);
            }
        });
    }
}
