<?php

namespace Database\Factories;

use App\Models\Paquete;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Paquete>
 */
class PaqueteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'nombre'      => fake()->unique()->words(2, true),
        'descripcion' => fake()->sentence(),
        'precio'      => fake()->randomFloat(2, 200, 1500),
        'duracion'    => fake()->randomElement(['Semanal', 'Quincenal', 'Mensual']),
        'estado'      => true,
    ];
}
}
