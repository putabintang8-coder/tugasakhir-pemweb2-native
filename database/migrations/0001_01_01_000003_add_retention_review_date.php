<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('archives', fn (Blueprint $table) => $table->date('next_review_on')->nullable());
    }

    public function down(): void
    {
        Schema::table('archives', fn (Blueprint $table) => $table->dropColumn('next_review_on'));
    }
};
