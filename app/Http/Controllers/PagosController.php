<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Pedido;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controllers\HasMiddleware;

class PagosController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function ($request, $next) {
                if ($request->user()?->email === 'empleado@dagal.com') {
                    abort(403, 'Acceso restringido: el perfil de empleado no tiene permiso para el módulo de pagos.');
                }

                return $next($request);
            },
        ];
    }

    private array $metodos = ['Efectivo', 'Transferencia bancaria', 'Depósito bancario', 'Pago con tarjeta'];

    public function index(Request $request)
    {
        $query = Pago::with('pedido.cliente');

        if ($request->filled('pedido_id')) {
            $query->where('pedido_id', $request->pedido_id);
        }

        if ($request->filled('desde') && $request->filled('hasta')) {
            $query->whereBetween('fecha_pago', [$request->desde, $request->hasta]);
        } elseif ($request->filled('desde')) {
            $query->where('fecha_pago', '>=', $request->desde);
        } elseif ($request->filled('hasta')) {
            $query->where('fecha_pago', '<=', $request->hasta);
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_pago', $request->fecha);
        }

        if ($request->filled('metodos')) {
            $query->whereIn('metodo_pago', $request->metodos);
        }

        $total_filtrado = (clone $query)->sum('monto');

        $pagos = $query->orderBy('fecha_pago', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $resumen = null;
        if ($request->filled('pedido_id')) {
            $pedido = Pedido::find($request->pedido_id);
            if ($pedido) {
                $pagado = $pedido->pagos()->sum('monto');
                $resumen = [
                    'total' => $pedido->total,
                    'pagado' => $pagado,
                    'saldo' => $pedido->total - $pagado,
                ];
            }
        }

        $pedidos = Pedido::with('cliente')->orderBy('numero_pedido')->get();
        $metodos = $this->metodos;

        return view('pagos.index', compact('pagos', 'pedidos', 'metodos', 'total_filtrado', 'resumen'));
    }

    public function estado(Request $request)
    {
        $pedidos = Pedido::with('cliente')
            ->withSum('pagos as total_pagado', 'monto')
            ->whereNotIn('estado', ['Cancelado'])
            ->orderBy('fecha_pedido', 'desc')
            ->get();

        $filtro = $request->get('filtro', 'todos');

        if ($filtro === 'pagados') {
            $pedidos = $pedidos->filter(fn ($p) => round($p->total - ($p->total_pagado ?? 0), 2) <= 0);
        } elseif ($filtro === 'pendientes') {
            $pedidos = $pedidos->filter(fn ($p) => round($p->total - ($p->total_pagado ?? 0), 2) > 0);
        }

        return view('pagos.estado', compact('pedidos', 'filtro'));
    }

    public function create(Request $request)
    {
        $pedidos = $this->pedidosConSaldo();
        $pedido_id = $request->pedido_id;
        $metodos = $this->metodos;

        return view('pagos.create', compact('pedidos', 'pedido_id', 'metodos'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        $pedido = Pedido::findOrFail($datos['pedido_id']);

        // Regla de negocio: el pago no puede superar el saldo pendiente
        $error = $this->errorDeSaldo($pedido, $datos['monto']);
        if ($error) {
            return back()->withInput()->withErrors(['monto' => $error]);
        }

        Pago::create($datos);

        return redirect()
            ->route('pagos.index', ['pedido_id' => $pedido->id])
            ->with('success', 'Pago registrado correctamente.');
    }

    public function edit(Pago $pago)
    {
        $pago->load('pedido.cliente');

        $pagado_otros = $pago->pedido->pagos()->where('id', '!=', $pago->id)->sum('monto');
        $disponible = $pago->pedido->total - $pagado_otros;
        $metodos = $this->metodos;

        return view('pagos.edit', compact('pago', 'disponible', 'metodos'));
    }

    public function update(Request $request, Pago $pago)
    {
        $request->merge(['pedido_id' => $pago->pedido_id]);

        $datos = $this->validar($request);

        $error = $this->errorDeSaldo($pago->pedido, $datos['monto'], $pago->id);
        if ($error) {
            return back()->withInput()->withErrors(['monto' => $error]);
        }

        $pago->update($datos);

        return redirect()
            ->route('pagos.index', ['pedido_id' => $pago->pedido_id])
            ->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()
            ->route('pagos.index')
            ->with('success', 'Pago eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'fecha_pago' => 'required|date|before_or_equal:today',
            'monto' => 'required|numeric|gt:0|max:99999999.99',
            'metodo_pago' => ['required', Rule::in($this->metodos)],
            'referencia' => 'nullable|string|max:100',
            'observacion' => 'nullable|string|max:500',
        ], [
            'pedido_id.required' => 'Debe seleccionar un pedido.',
            'pedido_id.exists' => 'El pedido seleccionado no existe.',
            'fecha_pago.required' => 'La fecha del pago es obligatoria.',
            'fecha_pago.date' => 'La fecha del pago no es válida.',
            'fecha_pago.before_or_equal' => 'La fecha del pago no puede ser futura.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número.',
            'monto.gt' => 'El monto debe ser mayor que cero.',
            'metodo_pago.required' => 'Debe seleccionar un método de pago.',
            'metodo_pago.in' => 'El método de pago no es válido.',
            'referencia.max' => 'La referencia no puede pasar de 100 caracteres.',
            'observacion.max' => 'La observación no puede pasar de 500 caracteres.',
        ]);
    }

    private function errorDeSaldo(Pedido $pedido, $monto, $ignorar = null): ?string
    {
        if ($pedido->estado === 'Cancelado') {
            return 'No se pueden registrar pagos en un pedido cancelado.';
        }

        $pagado = $pedido->pagos()
            ->when($ignorar, fn ($q) => $q->where('id', '!=', $ignorar))
            ->sum('monto');

        $saldo = round($pedido->total - $pagado, 2);

        if (round($monto, 2) > $saldo) {
            return 'El monto (' . number_format($monto, 2) . ') supera el saldo pendiente del pedido (' . number_format($saldo, 2) . ').';
        }

        return null;
    }

    private function pedidosConSaldo()
    {
        return Pedido::with('cliente')
            ->withSum('pagos as total_pagado', 'monto')
            ->whereNotIn('estado', ['Cancelado'])
            ->orderBy('fecha_pedido', 'desc')
            ->get()
            ->filter(fn ($p) => round($p->total - ($p->total_pagado ?? 0), 2) > 0);
    }
}