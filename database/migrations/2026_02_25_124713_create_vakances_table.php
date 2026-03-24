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
        Schema::create('vakances', function (Blueprint $table) {
            $table->id();
    $table->string('nosaukums');
    $table->text('apraksts');
    $table->string('nozare');
    $table->decimal('alga', 10, 2)->nullable();
    $table->date('pieteiksanas_termiņš')->nullable();

    $table->timestamps();

    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vakances');
    }
};
