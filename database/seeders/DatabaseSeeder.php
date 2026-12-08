<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
<<<<<<< HEAD
            UserSeeder::class,
=======
>>>>>>> origin/pruebas
            ClienteSeeder::class,
            ProductoSeeder::class,
            EquipoSeeder::class,
            PaqueteSeeder::class,
            PedidoSeeder::class,
<<<<<<< HEAD
            PagoSeeder::class,
=======

        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
>>>>>>> origin/pruebas
        ]);
    }
}
