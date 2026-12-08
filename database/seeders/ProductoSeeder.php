<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Garrafón de 5 galones', 'categoria' => 'Garrafón', 'capacidad_litros' => 18.93, 'precio_venta' => 40, 'costo_produccion' => 22, 'existencia' => 150, 'stock_minimo' => 30],
            ['nombre' => 'Botella de 1 galón', 'categoria' => 'Botella', 'capacidad_litros' => 3.79, 'precio_venta' => 18, 'costo_produccion' => 10, 'existencia' => 120, 'stock_minimo' => 25],
            ['nombre' => 'Botella de 1 litro', 'categoria' => 'Botella', 'capacidad_litros' => 1, 'precio_venta' => 10, 'costo_produccion' => 5, 'existencia' => 200, 'stock_minimo' => 40],
            ['nombre' => 'Botella de 500 ml', 'categoria' => 'Botella', 'capacidad_litros' => 0.5, 'precio_venta' => 7, 'costo_produccion' => 3.5, 'existencia' => 15, 'stock_minimo' => 20],
        ];

        foreach ($productos as $datos) {
            Producto::create($datos + [
                'descripcion' => 'Agua purificada ' . strtolower($datos['nombre']),
                'estado'      => true,
            ]);
        }
    }
}
