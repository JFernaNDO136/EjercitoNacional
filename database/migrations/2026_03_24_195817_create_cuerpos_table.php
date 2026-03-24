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
        Schema::create('cuerpos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('denominacion');
            $table->foreignId('cuerpo_id')->constrained('cuerpos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuerpos');
    }
};
