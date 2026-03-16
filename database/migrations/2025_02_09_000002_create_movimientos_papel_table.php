<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_papel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_papel_id')->constrained('productos_papel')->cascadeOnDelete();
            $table->string('tipo', 10); // entrada, salida, ajuste
            $table->integer('cantidad_cajas');
            $table->string('motivo', 160)->nullable();
            $table->string('usuario', 60)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_papel');
    }
};
