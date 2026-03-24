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
        if (! Schema::hasTable('applications')) {
            Schema::create('applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                // reference the existing vakances table
                $table->foreignId('vacancy_id')->constrained('vakances')->onDelete('cascade');
                $table->enum('status', ['gaida', 'pieņemts', 'noraidīts'])->default('gaida');
                $table->timestamps();

                $table->unique(['user_id', 'vacancy_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
