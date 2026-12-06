<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'nombre'           => fake()->unique()->words(2, true),
        'categoria'        => fake()->randomElement(['Botellón', 'Garrafón', 'Botella', 'Bolsa']),
        'descripcion'      => fake()->sentence(),
        'capacidad_litros' => fake()->randomElement([0.5, 1, 5, 20]),
        'precio_venta'     => fake()->randomFloat(2, 10, 120),
        'costo_produccion' => fake()->randomFloat(2, 5, 60),
        'existencia'       => fake()->numberBetween(0, 200),
        'stock_minimo'     => fake()->numberBetween(5, 30),
        'estado'           => true,
        ];
    }
}
