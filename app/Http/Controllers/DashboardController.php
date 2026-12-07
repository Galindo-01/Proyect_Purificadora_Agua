<?php

namespace App\Http\Controllers;


use App\Models\Pago;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;

class DashboardController extends Controller
{
    public function index()
    {
        $clientes = Cliente::count();
        $pedidos = Pedido::count();
        $pendientes = Pedido::where('estado', 'Pendiente')->count();
        $distribucion_count = Pedido::where('estado', 'En distribución')->count();
        $ingresos = Pago::sum('monto');

        
        $total_pedidos = Pedido::whereNotIn('estado', ['Cancelado'])->sum('total');
        $pagado = Pago::whereHas('pedido', function ($query) {
            $query->whereNotIn('estado', ['Cancelado']);
        })->sum('monto');
        $saldo = $total_pedidos - $pagado;

        $productos_activos = Producto::where('estado', true)->count();
        $productos_stock = Producto::where('existencia', '>', 0)->count();


        $meses = [];
        $pedidos_por_mes = [];
        $ingresos_por_mes = [];

        for ($i = 5; $i >= 0; $i--) {
            $mes = now()->startOfMonth()->subMonths($i);

            $meses[] = $mes->format('m/Y');

            $pedidos_por_mes[] = Pedido::whereYear('fecha_pedido', $mes->year)
                ->whereMonth('fecha_pedido', $mes->month)
                ->count();

            $ingresos_por_mes[] = (float) Pago::whereYear('fecha_pago', $mes->year)
                ->whereMonth('fecha_pago', $mes->month)
                ->sum('monto');
        }

        $por_estado = Pedido::selectRaw('estado, count(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $estados = $por_estado->keys();
        $estados_total = $por_estado->values();

        $top_clientes = Cliente::whereHas('pedidos')
            ->withCount('pedidos')
            ->orderBy('pedidos_count', 'desc')
            ->take(5)
            ->get();

       
        $ultimos_pedidos = Pedido::with('cliente')
            ->orderBy('fecha_pedido', 'desc')
            ->take(5)
            ->get();

       
        $productos_vendidos = Producto::withSum('pedidos as unidades', 'pedido_producto.cantidad')
            ->orderBy('unidades', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact([
            'clientes_count',
            'pedidos_count',
            'pendientes_count',
            'distribucion_count',
            'ingresos',
            'saldo',
            'productos_activos',
            'productos_stock',
            'meses',
            'pedidos_por_mes',
            'ingresos_por_mes',
            'estados',
            'estados_total',
            'top_clientes',
            'ultimos_pedidos',
            'productos_vendidos',
        ]));
    }
}
