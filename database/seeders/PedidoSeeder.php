<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $clientes  = Cliente::all();
        $productos = Producto::all();
        $paquetes  = Paquete::all();

        for ($i = 1; $i <= 15; $i++) {
            $cliente = $clientes->random();
            $fecha   = now()->subDays(rand(0, 60));

            // Se reparten los tres casos: solo paquete, solo productos, ambos
            $caso = $i % 3;
            $paqueteId = $caso !== 1 ? $paquetes->random()->id : null;

            $sueltos = [];
            if ($caso !== 0) {
                foreach ($productos->random(rand(1, 2)) as $producto) {
                    $sueltos[] = ['producto_id' => $producto->id, 'cantidad' => rand(1, 5)];
                }
            }

            // Mismo método que usan el sistema y la landing
            $pedido = Pedido::registrar([
                'cliente_id'        => $cliente->id,
                'fecha_pedido'      => $fecha->toDateString(),
                'fecha_entrega'     => $fecha->copy()->addDays(rand(1, 5))->toDateString(),
                'direccion_entrega' => $cliente->direccion,
            ], $sueltos, $paqueteId);

            // Estados variados para que los filtros y el dashboard tengan datos
            $pedido->update(['estado' => fake()->randomElement(Pedido::ESTADOS)]);
        }
    }
}
