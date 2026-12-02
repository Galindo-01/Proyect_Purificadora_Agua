<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    $tipo = fake()->randomElement(['Persona', 'Empresa']);

    return [
        'nombre'             => fake()->name(),
        'tipo_cliente'       => $tipo,
        'identidad'          => fake()->numerify('####-####-#####'),
        'telefono'           => fake()->numerify('9###-####'),
        'correo_electronico' => fake()->unique()->safeEmail(),
        'direccion'          => fake()->address(),
        'nombre_empresa'     => $tipo === 'Empresa' ? fake()->company() : null,
        'estado'             => true,
    ];
}
}
