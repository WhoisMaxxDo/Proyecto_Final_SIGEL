<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventarioSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Computo', 'descripcion' => 'Laptops y tabletas', 'dias_max_prestamo' => 7],
            ['nombre' => 'Audiovisual', 'descripcion' => 'Proyectores, camaras y parlantes', 'dias_max_prestamo' => 3],
            ['nombre' => 'Electronica', 'descripcion' => 'Equipo de medicion y prototipado', 'dias_max_prestamo' => 14],
        ];

        foreach ($categorias as $categoria) {
            DB::table('categorias')->updateOrInsert(['nombre' => $categoria['nombre']], $categoria);
        }

        $idsCategorias = DB::table('categorias')->pluck('id', 'nombre');

        $equipos = [
            ['codigo' => 'COM-001', 'nombre' => 'Laptop Dell Latitude 5420', 'categoria' => 'Computo', 'estado' => 'disponible'],
            ['codigo' => 'COM-002', 'nombre' => 'Laptop Lenovo ThinkPad E14', 'categoria' => 'Computo', 'estado' => 'disponible'],
            ['codigo' => 'COM-003', 'nombre' => 'Tableta Samsung Galaxy Tab A8', 'categoria' => 'Computo', 'estado' => 'mantenimiento'],
            ['codigo' => 'AUD-001', 'nombre' => 'Proyector Epson PowerLite', 'categoria' => 'Audiovisual', 'estado' => 'disponible'],
            ['codigo' => 'AUD-002', 'nombre' => 'Camara Canon EOS Rebel T7', 'categoria' => 'Audiovisual', 'estado' => 'disponible'],
            ['codigo' => 'AUD-003', 'nombre' => 'Parlante JBL Charge 5', 'categoria' => 'Audiovisual', 'estado' => 'baja'],
            ['codigo' => 'ELE-001', 'nombre' => 'Multimetro Fluke 117', 'categoria' => 'Electronica', 'estado' => 'disponible'],
            ['codigo' => 'ELE-002', 'nombre' => 'Kit Arduino Uno', 'categoria' => 'Electronica', 'estado' => 'disponible'],
        ];

        foreach ($equipos as $equipo) {
            DB::table('equipos')->updateOrInsert(
                ['codigo' => $equipo['codigo']],
                [
                    'nombre' => $equipo['nombre'],
                    'categoria_id' => $idsCategorias[$equipo['categoria']],
                    'estado' => $equipo['estado'],
                ],
            );
        }
    }
}
