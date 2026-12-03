<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;

class DashboardController extends Controller
{
    $sinEntregar = ['Confirmado', 'En preparacion', 'Pendiente', 'En distribucion'];
    $Ingresos = Pago::sum('monto');
    $totalPedido = Pedido::whereNotIn('estado', ['Cancelado'])->sum('total');

    $pagoValido = Pago::whereHas ('pedido', function ($query) { 
        return $query->whereNotIn('estado', ['Cancelado']);
    });
    
    $tarjetas = [
      'clientes' => Cliente::count(),
      'pedidos' => Pedido::count(),
      'pedientes' => Pedido::where('estado', 'Pediente')->count(),
      'sinEntregar' => Pedido::whereIn('estado', $sinEntregar)->count(),

      'ingresos' => $Ingresos,
      'saldo' => $totalPedido - $pagoValido,
      'distribucion' => Pedido::where('estado', 'En distribucion')->count(),
      'productosActivos' => Producto::where('estado', true)->count(),
      'productosConstock' => Producto::where('existencias', '>', 0)->count(),
    ];

    $pedidoMes = $this->serie(
        Pedido::selectRaw("Date_Format(fecha_pedido,'2027/11') as mes_anio, count(*) as total, SUM(monto) as total_dinero")
        ->groupBy('mes_anio')
        ->orderBy('mes_anio', 'asc')
        ->get()
    );

    
}
