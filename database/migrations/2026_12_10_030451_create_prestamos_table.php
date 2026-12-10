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
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users');
            $table->foreignId('operador_id')->constrained('users');
            $table->foreignId('aprobado_por')->nullable()->constrained('users');
            
            $table->enum('estado', [
                'solicitado',
                'aprobado',
                'entregado',
                'devuelto',
                'cancelado',
            ])->default('solicitado');

            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->dateTime('creado_en')->useCurrent();

            $table->index(['estado', 'fecha_inicio', 'fecha_fin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
