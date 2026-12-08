<?php

namespace Database\Seeders;

<<<<<<< HEAD
use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        $equipos = [
           
            ['Filtro de sedimentos', 'Filtración', 'Retiene partículas antes de la ósmosis.', 'EQ-001', 6, 5, 3, 'Activo'],
            ['Tanque de almacenamiento 5000 L', 'Almacenamiento', 'Almacena agua purificada.', 'EQ-002', 3, 3, 5, 'Activo'],
            ['Bomba de agua', 'Bombeo', 'Bomba de presión para la línea de producción.', 'EQ-003', 4, 3, 2, 'Activo'],
            ['Sistema de ósmosis inversa', 'Purificación', 'Equipo principal de purificación.', 'EQ-004', 2, 2, 4, 'Activo'],
            ['Máquina de llenado', 'Envasado', 'Llena garrafones y botellas.', 'EQ-005', 2, 1, 3, 'En mantenimiento'],
            ['Máquina de sellado', 'Envasado', 'Sella tapas de botellas.', 'EQ-006', 2, 2, 2, 'Activo'],
            ['Lavadora de garrafones', 'Lavado', 'Lavado y desinfección de garrafones.', 'EQ-007', 1, 0, 6, 'Fuera de servicio'],
            ['Medidor de calidad del agua', 'Control de calidad', 'Mide TDS y pH.', 'EQ-008', 5, 5, 1, 'Activo'],
            ['Vehículo de distribución', 'Transporte', 'Camión para entregas.', 'EQ-009', 3, 2, 4, 'Activo'],
            ['Refrigerador exhibidor', 'Exhibición', 'Exhibidor para punto de venta.', 'EQ-010', 4, 4, null, 'Activo'],
        ];

        foreach ($equipos as [$nombre, $categoria, $descripcion, $codigo, $total, $disponible, $anios, $estado]) {
            Equipo::create([
                'nombre' => $nombre,
                'categoria' => $categoria,
                'descripcion' => $descripcion,
                'codigo' => $codigo,
                'cantidad_total' => $total,
                'cantidad_disponible' => $disponible,
                'fecha_adquisicion' => $anios ? now()->subYears($anios)->toDateString() : null,
                'estado' => $estado,
            ]);
        }
=======
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipo;

class EquipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Equipo::factory()->count(10)->create();
>>>>>>> origin/pruebas
    }
}
