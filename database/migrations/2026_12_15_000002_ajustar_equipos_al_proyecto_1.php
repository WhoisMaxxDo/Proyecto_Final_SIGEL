<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->string('codigo', 50)->change();
            $table->string('nombre', 150)->change();
            $table->unsignedInteger('version')->default(1)->after('estado');
            $table->dropColumn(['imagen', 'descripcion']);
        });

        Schema::create('equipo_imagenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos');
            $table->string('nombre_archivo', 100)->unique();
            $table->string('mime', 50);
            $table->dateTime('creado_en')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo_imagenes');

        Schema::table('equipos', function (Blueprint $table) {
            $table->string('codigo', 30)->change();
            $table->string('nombre', 100)->change();
            $table->dropColumn('version');
            $table->string('descripcion', 255)->nullable()->after('nombre');
            $table->string('imagen', 255)->nullable()->after('descripcion');
        });
    }
};
