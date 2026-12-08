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

        $paquetes = [
            ['nombre' => 'Hogar básico', 'precio' => 75, 'duracion' => 'Semanal', 'productos' => [$garrafon->id => 2]],
            ['nombre' => 'Hogar familiar', 'precio' => 150, 'duracion' => 'Semanal', 'productos' => [$garrafon->id => 4]],
            ['nombre' => 'Oficina pequeña', 'precio' => 370, 'duracion' => 'Quincenal', 'productos' => [$garrafon->id => 10]],
            ['nombre' => 'Oficina empresarial', 'precio' => 720, 'duracion' => 'Mensual', 'productos' => [$garrafon->id => 20]],
            ['nombre' => 'Distribución mensual', 'precio' => 360, 'duracion' => 'Mensual', 'productos' => [$garrafon->id => 8, $galon->id => 4]],
        ];

        foreach ($paquetes as $datos) {
            $paquete = Paquete::create([
                'nombre'      => $datos['nombre'],
                'descripcion' => 'Paquete ' . strtolower($datos['duracion']) . ' de agua purificada',
                'precio'      => $datos['precio'],
                'duracion'    => $datos['duracion'],
                'estado'      => true,
            ]);

            foreach ($datos['productos'] as $productoId => $cantidad) {
                $paquete->productos()->attach($productoId, ['cantidad' => $cantidad]);
            }
        }
    }
}
