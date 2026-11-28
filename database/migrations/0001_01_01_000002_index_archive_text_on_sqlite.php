<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }
        DB::statement("CREATE VIRTUAL TABLE archive_search USING fts5(title, description, content='archives', content_rowid='id')");
        DB::unprepared('CREATE TRIGGER archive_search_insert AFTER INSERT ON archives BEGIN
            INSERT INTO archive_search(rowid, title, description) VALUES (NEW.id, NEW.title, NEW.description); END');
        DB::unprepared("CREATE TRIGGER archive_search_delete AFTER DELETE ON archives BEGIN
            INSERT INTO archive_search(archive_search, rowid, title, description) VALUES ('delete', OLD.id, OLD.title, OLD.description); END");
        DB::unprepared("CREATE TRIGGER archive_search_update AFTER UPDATE OF title, description ON archives BEGIN
            INSERT INTO archive_search(archive_search, rowid, title, description) VALUES ('delete', OLD.id, OLD.title, OLD.description);
            INSERT INTO archive_search(rowid, title, description) VALUES (NEW.id, NEW.title, NEW.description); END");
        DB::statement("INSERT INTO archive_search(archive_search) VALUES ('rebuild')");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            foreach (['insert', 'delete', 'update'] as $operation) {
                DB::statement("DROP TRIGGER archive_search_$operation");
            }
            DB::statement('DROP TABLE archive_search');
        }
    }
};
