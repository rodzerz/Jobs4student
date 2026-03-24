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
        Schema::table('vakances', function (Blueprint $table) {
            $table->dropColumn('pieteiksanas_termiņš');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vakances', function (Blueprint $table) {
            $table->date('pieteiksanas_termiņš')->nullable();
        });
    }
};
