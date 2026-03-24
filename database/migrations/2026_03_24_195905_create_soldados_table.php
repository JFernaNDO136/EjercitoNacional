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
        Schema::create('soldados', function (Blueprint $table) {
    $table->id();
    $table->string('codigo')->unique();
    $table->string('nombre');
    $table->string('apellidos');
    $table->string('grado');
    $table->unsignedBigInteger('cuerpo_id');
    $table->unsignedBigInteger('compania_id');
    $table->unsignedBigInteger('cuartel_id');
    $table->foreign('cuerpo_id')->references('id')->on('cuerpos')->onDelete('cascade');
    $table->foreign('compania_id')->references('id')->on('companias')->onDelete('cascade');
    $table->foreign('cuartel_id')->references('id')->on('cuarteles')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soldados');
    }
};
