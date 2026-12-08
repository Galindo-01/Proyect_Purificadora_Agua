<?php

namespace Database\Seeders;

use App\Models\Pago;
use App\Models\Pedido;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder
{
    private array $metodos = [
        'Efectivo',
        'Transferencia bancaria',
        'Depósito bancario',
        'Pago con tarjeta',
    ];

   
    public function run(): void
    {
        mt_srand(2027); 

        $pedidos = Pedido::orderBy('id')->get();

        foreach ($pedidos as $indice => $pedido) {
            $total = (float) $pedido->total;
            $fecha = Carbon::parse($pedido->fecha_pedido);

            if ($pedido->numero_pedido === 'PED-DEMO-001') {
                $montos = [100.00];
            } elseif ($pedido->estado === 'Entregado') {
                
                $primero = round($total * 0.6, 2);
                $montos = $indice % 2 === 0
                    ? [$total]
                    : [$primero, round($total - $primero, 2)];
            } elseif (in_array($pedido->estado, ['Confirmado', 'En preparación', 'En distribución'])) {
                $montos = [round($total * 0.5, 2)];
            } else {
                $montos = []; 
            }

            foreach ($montos as $k => $monto) {
                $fechaPago = $fecha->copy()->addDays($k * 3 + mt_rand(0, 2));
                if ($fechaPago->gt(Carbon::now())) {
                    $fechaPago = Carbon::now(); 
                }

                $metodo = $pedido->numero_pedido === 'PED-DEMO-001'
                    ? 'Efectivo'
                    : $this->metodos[mt_rand(0, 3)];

                Pago::create([
                    'pedido_id' => $pedido->id,
                    'fecha_pago' => $fechaPago->toDateString(),
                    'monto' => $monto,
                    'metodo_pago' => $metodo,
                    'referencia' => $metodo === 'Efectivo' ? null : 'REF-' . mt_rand(100000, 999999),
                    'observacion' => $pedido->numero_pedido === 'PED-DEMO-001' ? 'Anticipo' : null,
                ]);
            }
        }
    }
}