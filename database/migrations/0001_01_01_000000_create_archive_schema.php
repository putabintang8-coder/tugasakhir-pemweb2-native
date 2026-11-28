<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('units');
            $table->string('code', 20)->unique();
            $table->string('name', 150);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles');
            $table->foreignId('unit_id')->constrained('units');
            $table->string('name', 150);
            $table->string('email', 150)->unique();
            $table->string('password_hash', 255);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('retention_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->unsignedInteger('active_years');
            $table->unsignedInteger('inactive_years');
            $table->string('final_disposition', 20);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('classifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('classifications');
            $table->foreignId('retention_schedule_id')->nullable()->constrained('retention_schedules');
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->timestamps();
        });

        Schema::create('archives', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 100)->unique();
            $table->string('title', 255);
            $table->text('description');
            $table->foreignId('classification_id')->constrained('classifications');
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('created_by')->constrained('users');
            $table->string('archive_type', 10);
            $table->string('confidentiality', 15);
            $table->date('archive_date');
            $table->string('status', 15)->default('aktif');
            $table->date('retention_end_date')->nullable();
            $table->string('physical_location', 150)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['classification_id', 'unit_id', 'status']);
        });

        Schema::create('archive_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('archive_id')->constrained('archives');
            $table->unsignedInteger('version_no');
            $table->string('file_name', 255);
            $table->string('storage_path', 500);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->char('checksum_sha256', 64);
            $table->boolean('is_current');
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamp('uploaded_at');
            $table->timestamps();
            $table->unique(['archive_id', 'version_no']);
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->timestamps();
        });

        Schema::create('archive_tags', function (Blueprint $table) {
            $table->foreignId('archive_id')->constrained('archives');
            $table->foreignId('tag_id')->constrained('tags');
            $table->timestamps();
            $table->primary(['archive_id', 'tag_id']);
        });

        Schema::create('archive_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('archive_id')->constrained('archives');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->string('permission', 10);
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('archive_id')->constrained('archives');
            $table->foreignId('borrower_id')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->text('purpose');
            $table->timestamp('requested_at');
            $table->date('due_date');
            $table->timestamp('returned_at')->nullable();
            $table->string('status', 15);
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->foreignId('archive_id')->nullable()->constrained('archives');
            $table->string('action', 50);
            $table->string('ip_address', 45)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['archive_id', 'created_at']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('archive_access');
        Schema::dropIfExists('archive_tags');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('archive_files');
        Schema::dropIfExists('archives');
        Schema::dropIfExists('classifications');
        Schema::dropIfExists('retention_schedules');
        Schema::dropIfExists('users');
        Schema::dropIfExists('units');
        Schema::dropIfExists('roles');
    }
};
