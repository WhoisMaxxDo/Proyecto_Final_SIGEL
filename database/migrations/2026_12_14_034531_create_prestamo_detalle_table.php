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
        Schema::create('prestamo_detalle', function (Blueprint $table) {
            $table->foreignId('prestamo_id')->constrained('prestamos');
            $table->foreignId('equipo_id');
            $table->dateTime('fecha_devolucion')->nullable();

            $table->primary(['prestamo_id', 'equipo_id']);
            $table->index('equipo_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamo_detalle');
    }
};
