<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
<<<<<<< HEAD
            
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
=======
            ['nombre' => 'Garrafón de 5 galones', 'categoria' => 'Garrafón', 'capacidad_litros' => 18.93, 'precio_venta' => 40, 'costo_produccion' => 22, 'existencia' => 150, 'stock_minimo' => 30],
            ['nombre' => 'Botella de 1 galón', 'categoria' => 'Botella', 'capacidad_litros' => 3.79, 'precio_venta' => 18, 'costo_produccion' => 10, 'existencia' => 120, 'stock_minimo' => 25],
            ['nombre' => 'Botella de 1 litro', 'categoria' => 'Botella', 'capacidad_litros' => 1, 'precio_venta' => 10, 'costo_produccion' => 5, 'existencia' => 200, 'stock_minimo' => 40],
            ['nombre' => 'Botella de 500 ml', 'categoria' => 'Botella', 'capacidad_litros' => 0.5, 'precio_venta' => 7, 'costo_produccion' => 3.5, 'existencia' => 15, 'stock_minimo' => 20],
        ];

        foreach ($productos as $datos) {
            Producto::create($datos + [
                'descripcion' => 'Agua purificada ' . strtolower($datos['nombre']),
                'estado'      => true,
>>>>>>> origin/pruebas
            ]);
        }
    }
}
