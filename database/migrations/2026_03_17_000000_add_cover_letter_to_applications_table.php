<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('applications') && ! Schema::hasColumn('applications', 'cover_letter')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->text('cover_letter')->nullable()->after('vacancy_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('applications') && Schema::hasColumn('applications', 'cover_letter')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('cover_letter');
            });
        }
    }
};
