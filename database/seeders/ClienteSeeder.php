<?php

namespace Database\Seeders;

<<<<<<< HEAD
use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
           
            ['María Fernández', 'Persona', 'ID-0001', '5550-0101', 'maria.fernandez@example.com', 'Barrio El Centro, Calle 3 #12', null, true],
            ['Carlos Méndez', 'Persona', 'ID-0002', '5550-0102', 'carlos.mendez@example.com', 'Col. Las Flores, Bloque B casa 8', null, true],
            ['Ana López', 'Persona', 'ID-0003', '5550-0103', 'ana.lopez@example.com', 'Res. Los Pinos, Calle 5 #20', null, true],
            ['José Ramírez', 'Persona', 'ID-0004', '5550-0104', 'jose.ramirez@example.com', 'Barrio La Merced, Av. 2 #45', null, true],
            ['Lucía Torres', 'Persona', 'ID-0005', '5550-0105', 'lucia.torres@example.com', 'Col. Miramar, Calle 7 #9', null, true],
           
            ['Pedro Castillo', 'Persona', 'ID-0006', '5550-0106', 'pedro.castillo@example.com', 'Barrio San Rafael, Calle 1 #3', null, false],

            
            ['Laura Ordóñez', 'Empresa', null, '5550-0201', 'compras@oficinasdelnorte.example.com', 'Zona Industrial, Edificio Norte, Piso 2', 'Oficinas del Norte S.A.', true],
            ['Roberto Salinas', 'Empresa', null, '5550-0202', 'admin@labrisa.example.com', 'Blvd. Costero, Local 14', 'Restaurante La Brisa', true],
            ['Elena Vargas', 'Empresa', null, '5550-0203', 'logistica@clinicasantamarta.example.com', 'Av. Principal #100', 'Clínica Santa Marta', true],
            ['Marcos Peña', 'Empresa', null, '5550-0204', 'direccion@colegiohorizonte.example.com', 'Col. Educativa, Calle 10', 'Colegio Nuevo Horizonte', true],
        ];

        foreach ($clientes as [$nombre, $tipo, $identidad, $telefono, $correo, $direccion, $empresa, $estado]) {
            Cliente::create([
                'nombre' => $nombre,
                'tipo_cliente' => $tipo,
                'identidad' => $identidad,
                'telefono' => $telefono,
                'correo_electronico' => $correo,
                'direccion' => $direccion,
                'nombre_empresa' => $empresa,
                'estado' => $estado,
            ]);
        }
    }
}
=======
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cliente::factory()->count(15)->create();
    }
}
>>>>>>> origin/pruebas
