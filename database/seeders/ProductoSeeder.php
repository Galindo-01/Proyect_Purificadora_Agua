<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            
            ['Garrafón de 5 galones', 'Garrafón', 'Presentación para hogares y oficinas.', 18.93, 45.00, 22.00, 120, 30, true],
            ['Botella de 1 galón', 'Botella', 'Presentación familiar.', 3.79, 15.00, 7.00, 45, 50, true],      
            ['Botella de 1 litro', 'Botella', 'Presentación individual.', 1.00, 5.00, 2.20, 300, 80, true],
            ['Botella de 500 ml', 'Botella', 'Presentación personal.', 0.50, 3.00, 1.20, 25, 60, true],      
            ['Bolsa de agua 500 ml', 'Bolsa', 'Presentación económica (descontinuada).', 0.50, 1.50, 0.60, 0, 20, false], 
        ];

        foreach ($productos as [$nombre, $categoria, $descripcion, $litros, $precio, $costo, $existencia, $minimo, $estado]) {
            Producto::create([
                'nombre' => $nombre,
                'categoria' => $categoria,
                'descripcion' => $descripcion,
                'capacidad_litros' => $litros,
                'precio_venta' => $precio,
                'costo_produccion' => $costo,
                'existencia' => $existencia,
                'stock_minimo' => $minimo,
                'estado' => $estado,
            ]);
        }
    }
}
