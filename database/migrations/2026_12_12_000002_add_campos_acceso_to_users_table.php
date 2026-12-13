<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('rol_id')->default(2)->after('id')->constrained('roles');
            $table->boolean('activo')->default(true)->after('password');
            $table->unsignedInteger('intentos_fallidos')->default(0)->after('activo');
            $table->dateTime('bloqueado_hasta')->nullable()->after('intentos_fallidos');
            $table->dateTime('eliminado_en')->nullable()->after('bloqueado_hasta');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol_id']);
            $table->dropColumn(['rol_id', 'activo', 'intentos_fallidos', 'bloqueado_hasta', 'eliminado_en']);
        });
    }
};
