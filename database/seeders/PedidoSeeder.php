<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Pedido;
use App\Models\Producto;
<<<<<<< HEAD
use Carbon\Carbon;
=======
>>>>>>> origin/pruebas
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
<<<<<<< HEAD
    private int $contador = 0;
    public function run(): void
    {
    
        $clientes = Cliente::where('estado', true)->get()->values();
        $productos = Producto::where('estado', true)->get()->values();
        $paquetes = Paquete::with('productos')->where('estado', true)->get()->values();

        
        for ($mesesAtras = 5; $mesesAtras >= 0; $mesesAtras--) {
            for ($n = 0; $n < 4; $n++) {
                $fecha = Carbon::now()->startOfMonth()->subMonthsNoOverflow($mesesAtras);
                $tope = $mesesAtras === 0 ? max(1, Carbon::now()->day) : 27;
                $fecha->day(mt_rand(1, $tope)); 

                
                $indice = (int) floor(pow(mt_rand() / mt_getrandmax(), 2) * $clientes->count());
                $cliente = $clientes[$indice];

                $estado = $this->estadoSegun($mesesAtras, $n);

                if ($n === 2 && $paquetes->isNotEmpty()) {
                    
                    $paquete = $paquetes[mt_rand(0, $paquetes->count() - 1)];
                    $lineas = [];
                    foreach ($paquete->productos as $producto) {
                        $lineas[] = [$producto, $producto->pivot->cantidad];
                    }
                } else {
                    
                    $paquete = null;
                    $lineas = [];
                    $cuantos = mt_rand(1, 3);
                    for ($k = 0; $k < $cuantos; $k++) {
                        $i = mt_rand(0, $productos->count() - 1);
                        $lineas[$i] = [$productos[$i], mt_rand(1, 10)]; 
                    }
                    $lineas = array_values($lineas);
                }

                $this->crearPedido($cliente, $fecha, $estado, $lineas, $paquete, $n);
            }
        }

        $this->crearPedidoDemo();
    }

    private function estadoSegun(int $mesesAtras, int $n): string
    {
        if ($mesesAtras >= 2) {
            return ($mesesAtras + $n) % 7 === 0 ? 'Cancelado' : 'Entregado';
        }

        if ($mesesAtras === 1) {
            return ['Entregado', 'Entregado', 'En distribución', 'Cancelado'][$n];
        }

        
        return ['Pendiente', 'Confirmado', 'En preparación', 'En distribución'][$n];
    }

    private function crearPedido(Cliente $cliente, Carbon $fecha, string $estado, array $lineas, ?Paquete $paquete, int $n): Pedido
    {
        $subtotal = 0;
        foreach ($lineas as [$producto, $cantidad]) {
            $subtotal += $producto->precio_venta * $cantidad;
        }
        $subtotal = round($subtotal, 2);

        
        if ($paquete) {
            $descuento = max(0, round($subtotal - $paquete->precio, 2));
        } else {
            $descuento = $n === 1 ? round($subtotal * 0.05, 2) : 0; 
        }
        

        $total = round($subtotal - $descuento, 2);

        $entrega = in_array($estado, ['Pendiente', 'Cancelado'])
            ? null
            : $fecha->copy()->addDays(2);

        $pedido = Pedido::create([
            'cliente_id' => $cliente->id,
            'paquete_id' => $paquete?->id,
            'numero_pedido' => $this->siguienteNumero($fecha),
            'fecha_pedido' => $fecha->toDateString(),
            'fecha_entrega' => $entrega?->toDateString(),
            'direccion_entrega' => $cliente->direccion,
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'total' => $total,
            'estado' => $estado,
            'observaciones' => null,
        ]);

        foreach ($lineas as [$producto, $cantidad]) {
            $pedido->productos()->attach($producto->id, [
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio_venta,
                'subtotal' => round($producto->precio_venta * $cantidad, 2),
            ]);
        }

        return $pedido;
    }

    private function siguienteNumero(Carbon $fecha): string
    {
        $this->contador++;

        return 'PED-' . $fecha->format('Y') . '-' . str_pad((string) $this->contador, 4, '0', STR_PAD_LEFT);
    }

   
    
    private function crearPedidoDemo(): void
    {
        $cliente = Cliente::where('tipo_cliente', 'Empresa')->where('estado', true)->first();
        $garrafon = Producto::where('nombre', 'Garrafón de 5 galones')->firstOrFail();
        $cantidad = 5;
        $total = round($garrafon->precio_venta * $cantidad, 2);

        $pedido = Pedido::create([
            'cliente_id' => $cliente->id,
            'paquete_id' => null,
            'numero_pedido' => 'PED-DEMO-001',
            'fecha_pedido' => today()->toDateString(),
            'fecha_entrega' => today()->addDays(2)->toDateString(),
            'direccion_entrega' => $cliente->direccion,
            'subtotal' => $total,
            'descuento' => 0,
            'total' => $total,
            'estado' => 'Confirmado',
            'observaciones' => 'Pedido de práctica para la demostración de pagos.',
        ]);

        $pedido->productos()->attach($garrafon->id, [
            'cantidad' => $cantidad,
            'precio_unitario' => $garrafon->precio_venta,
            'subtotal' => $total,
        ]);
    }
}
=======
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
>>>>>>> origin/pruebas
