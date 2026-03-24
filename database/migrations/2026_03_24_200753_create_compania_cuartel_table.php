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
        Schema::create('compania_cuartel', function (Blueprint $table) {
    $table->id();

    $table->foreignId('compania_id')
          ->constrained('companias')
          ->cascadeOnDelete();

    $table->foreignId('cuartel_id')
          ->constrained('cuarteles')
          ->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compania_cuartel');
    }
};
