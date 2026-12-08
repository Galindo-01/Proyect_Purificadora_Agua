<?php

namespace Database\Seeders;

use App\Models\Paquete;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class PaqueteSeeder extends Seeder
{
    public function run(): void
    {
        $garrafon = Producto::where('nombre', 'Garrafón de 5 galones')->first();
        $galon    = Producto::where('nombre', 'Botella de 1 galón')->first();

        // nombre, descripcion, precio, duracion, garrafones, botellas de 1 galon
        $paquetes = [
            ['Hogar básico',         '2 garrafones de 5 galones',  75,  'Semanal',   2,  0],
            ['Hogar familiar',       '4 garrafones de 5 galones',  150, 'Semanal',   4,  0],
            ['Oficina pequeña',      '10 garrafones de 5 galones', 370, 'Quincenal', 10, 0],
            ['Oficina empresarial',  '20 garrafones de 5 galones', 720, 'Mensual',   20, 0],
            ['Distribución mensual', '8 garrafones y 4 botellas de 1 galón', 360, 'Mensual', 8, 4],
        ];

        foreach ($paquetes as $datos) {
            $paquete = Paquete::create([
                'nombre'      => $datos[0],
                'descripcion' => $datos[1],
                'precio'      => $datos[2],
                'duracion'    => $datos[3],
                'estado'      => true,
            ]);

            // Agregamos los productos del paquete con su cantidad
            $paquete->productos()->attach($garrafon->id, ['cantidad' => $datos[4]]);

            if ($datos[5] > 0) {
                $paquete->productos()->attach($galon->id, ['cantidad' => $datos[5]]);
            }
        }
    }
}
