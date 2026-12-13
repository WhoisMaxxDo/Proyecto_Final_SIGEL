<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Administrador de Sistema', 'email' => 'admin@sigel.utn.ac.cr', 'rol_id' => Rol::ADMINISTRADOR],
            ['name' => 'Operador Principal', 'email' => 'operador@sigel.utn.ac.cr', 'rol_id' => Rol::OPERADOR],
            ['name' => 'Operador Secundario', 'email' => 'operador2@sigel.utn.ac.cr', 'rol_id' => Rol::OPERADOR],
        ];

        foreach ($usuarios as $usuario) {
            User::updateOrCreate(
                ['email' => $usuario['email']],
                $usuario + ['password' => 'PruebaSIGEL2026!', 'activo' => true],
            );
        }
    }
}
