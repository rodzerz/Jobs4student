<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user');
            }

            if (!Schema::hasColumn('users', 'numurs')) {
                $table->string('numurs')->nullable()->unique(); // unikāls telefons
            }

            // Pārliecināmies, ka e-pasts ir unikāls
            $table->string('email')->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'numurs')) {
                $table->dropUnique(['numurs']); // dzēš unikālo indeksu
                $table->dropColumn('numurs');
            }

            $table->string('email')->change(); // atceļ unikālo
        });
    }
};