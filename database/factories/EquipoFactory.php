<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    $total = fake()->numberBetween(1, 10);

    return [
        'codigo'              => fake()->unique()->bothify('EQ-###'),
        'nombre'              => fake()->words(2, true),
        'categoria'           => fake()->randomElement(['Dispensador', 'Filtro', 'Bomba', 'Enfriador']),
        'descripcion'         => fake()->sentence(),
        'fecha_adquisicion' => fake()->date(),
        'cantidad_total'      => $total,
        'cantidad_disponible' => fake()->numberBetween(0, $total),
        'estado'              => fake()->randomElement(['Activo', 'En mantenimiento', 'Fuera de servicio']),
    ];
}
}
