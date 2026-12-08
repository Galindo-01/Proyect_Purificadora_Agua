<?php

namespace Database\Seeders;

use App\Models\Paquete;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class PaqueteSeeder extends Seeder
{
    public function run(): void
    {
        $paquetes = [
            ['Hogar básico', '2 garrafones de 5 galones', 85.00, '1 mes', true,
                [['Garrafón de 5 galones', 2]]],
            ['Hogar familiar', '4 garrafones de 5 galones', 168.00, '1 mes', true,
                [['Garrafón de 5 galones', 4]]],
            ['Oficina pequeña', '10 garrafones de 5 galones', 420.00, '1 mes', true,
                [['Garrafón de 5 galones', 10]]],
            ['Oficina empresarial', '20 garrafones de 5 galones', 820.00, '1 mes', true,
                [['Garrafón de 5 galones', 20]]],
            ['Distribución mensual', 'Entregas periódicas según cantidad acordada', 700.00, 'Mensual', true,
                [['Garrafón de 5 galones', 16], ['Botella de 500 ml', 24]]],
            
            ['Promoción de temporada', 'Paquete de temporada ya finalizado', 140.00, '15 días', false,
                [['Garrafón de 5 galones', 3], ['Botella de 1 litro', 6]]],
        ];

        foreach ($paquetes as [$nombre, $descripcion, $precio, $duracion, $estado, $productos]) {
            $paquete = Paquete::create([
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'precio' => $precio,
                'duracion' => $duracion,
                'estado' => $estado,
            ]);

            foreach ($productos as [$nombreProducto, $cantidad]) {
                $producto = Producto::where('nombre', $nombreProducto)->firstOrFail();
                $paquete->productos()->attach($producto->id, ['cantidad' => $cantidad]);
            }
        }
    }
}
