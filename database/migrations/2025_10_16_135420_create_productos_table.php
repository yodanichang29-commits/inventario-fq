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
        Schema::create('productos', function (Blueprint $table) {
    $table->id();
    $table->string('codigo', 50)->unique();
    $table->string('nombre', 120);
    $table->string('proveedor', 120)->nullable();
    $table->string('categoria', 60)->nullable();
    $table->decimal('stock_kg', 10, 3)->default(0);
    $table->decimal('stock_min_kg', 10, 3)->default(0);
    $table->decimal('precio_kg', 10, 2)->nullable();
    $table->string('ubicacion', 60)->nullable();
    $table->text('notas')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
