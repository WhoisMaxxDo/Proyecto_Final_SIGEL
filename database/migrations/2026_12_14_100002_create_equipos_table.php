<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 100);
            $table->string('descripcion', 255)->nullable();
            $table->string('imagen', 255)->nullable();

            $table->enum('estado', [
                'disponible',
                'mantenimiento',
                'baja',
            ])->default('disponible');

            $table->dateTime('creado_en')->useCurrent();
            $table->dateTime('eliminado_en')->nullable();

            $table->index(['estado', 'eliminado_en']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
