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
        Schema::create('movimientos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
    $table->string('tipo', 10); // entrada, salida, ajuste
    $table->decimal('cantidad_kg', 10, 3);
    $table->string('motivo', 160)->nullable();
    $table->string('usuario', 60)->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
