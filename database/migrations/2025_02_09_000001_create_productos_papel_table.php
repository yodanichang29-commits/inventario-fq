<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos_papel', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 120);
            $table->string('proveedor', 120)->nullable();
            $table->string('categoria', 60)->nullable();
            $table->integer('stock_cajas')->default(0);
            $table->integer('stock_min_cajas')->default(0);
            $table->decimal('precio_caja', 10, 2)->nullable();
            $table->string('ubicacion', 60)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_papel');
    }
};
