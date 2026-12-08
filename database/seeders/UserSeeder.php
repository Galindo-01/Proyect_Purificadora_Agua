<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@purificadora.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'empleado@dagal.com'],
            [
                'name' => 'Empleado',
                'password' => Hash::make('password'),
            ]
        );
    }
}
