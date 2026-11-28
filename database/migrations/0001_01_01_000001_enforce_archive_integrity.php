<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const RULES = [
        'retention_schedules' => [
            'active_years' => 'active_years >= 0',
            'inactive_years' => 'inactive_years >= 0',
            'final_disposition' => "final_disposition IN ('musnah','permanen','dinilai_kembali')",
        ],
        'archives' => [
            'archive_type' => "archive_type IN ('digital','fisik')",
            'confidentiality' => "confidentiality IN ('publik','internal','rahasia')",
            'status' => "status IN ('draft','aktif','inaktif','musnah','permanen')",
        ],
        'archive_files' => ['version_no' => 'version_no >= 1'],
        'archive_access' => [
            'target' => '(user_id IS NULL) <> (unit_id IS NULL)',
            'permission' => "permission IN ('view','download','edit')",
        ],
        'loans' => ['status' => "status IN ('diajukan','disetujui','ditolak','dipinjam','dikembalikan','terlambat')"],
    ];

    public function up(): void
    {
        $sqlite = DB::getDriverName() === 'sqlite';
        foreach (self::RULES as $table => $rules) {
            foreach ($rules as $name => $expression) {
                if (!$sqlite) {
                    DB::statement("ALTER TABLE $table ADD CONSTRAINT ck_{$table}_$name CHECK ($expression)");
                    continue;
                }

                $columns = $name === 'target' ? ['user_id', 'unit_id'] : [$name];
                $condition = str_replace($columns, array_map(fn ($column) => 'NEW.'.$column, $columns), $expression);
                foreach (['INSERT', 'UPDATE'] as $event) {
                    DB::unprepared("CREATE TRIGGER ck_{$table}_{$name}_$event BEFORE $event ON $table
                        WHEN NOT ($condition) BEGIN SELECT RAISE(ABORT, 'Nilai $name tidak valid'); END");
                }
            }
        }

        foreach (['UPDATE', 'DELETE'] as $event) {
            $reject = $sqlite
                ? "BEGIN SELECT RAISE(ABORT, 'Log audit bersifat permanen'); END"
                : "SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Log audit bersifat permanen'";
            DB::unprepared("CREATE TRIGGER audit_logs_$event BEFORE $event ON audit_logs FOR EACH ROW $reject");
        }

        if (!$sqlite) {
            DB::statement('CREATE FULLTEXT INDEX archives_text ON archives (title, description)');
        }
    }

    public function down(): void
    {
        $sqlite = DB::getDriverName() === 'sqlite';
        if (!$sqlite) {
            DB::statement('DROP INDEX archives_text ON archives');
        }
        foreach (['UPDATE', 'DELETE'] as $event) {
            DB::statement("DROP TRIGGER audit_logs_$event");
        }
        foreach (self::RULES as $table => $rules) {
            foreach (array_keys($rules) as $name) {
                if ($sqlite) {
                    foreach (['INSERT', 'UPDATE'] as $event) {
                        DB::statement("DROP TRIGGER ck_{$table}_{$name}_$event");
                    }
                } else {
                    DB::statement("ALTER TABLE $table DROP CHECK ck_{$table}_$name");
                }
            }
        }
    }
};
