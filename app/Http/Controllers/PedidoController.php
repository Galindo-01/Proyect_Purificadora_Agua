<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;

class PedidoController extends Controller
{

    public function index(Request $request)
    {
        // traemos clientes con pedidos y pagos
        $consulta = Pedido::with(['cliente', 'pagos']);

        if ($request->filled('cliente_id')) {
            $consulta->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('desde') && $request->filled('hasta')) {
            $consulta->whereBetween('fecha_pedido', [$request->desde, $request->hasta]);
        }

        if ($request->filled('fecha')) {
            $consulta->whereDate('fecha_pedido', $request->fecha);
        }

        if ($request->filled('estados')) {
            $consulta->whereIn('estado', $request->estados);
        }

        if ($request->filled('pendientes_entrega')) {
            $consulta->whereIn('estado', ['Pendiente', 'Confirmado', 'En preparación', 'En distribución']);
        }

        $pedidos = $consulta->orderBy('fecha_pedido', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $clientes = Cliente::orderBy('nombre')->get();

        return view('pedidos.index', compact('pedidos', 'clientes'));
    }


    public function create()
    {
        // mandamos a llamar los datos pal formulario de la bd
        $clientes  = Cliente::where('estado', true)->orderBy('nombre')->get();
        $productos = Producto::where('estado', true)->orderBy('nombre')->get();
        $paquetes  = Paquete::where('estado', true)->orderBy('nombre')->get();

        return view('pedidos.create', compact('clientes', 'productos', 'paquetes'));
    }


    public function store(Request $request)
    {
        // Validaciones 
        $request->validate([
            'cliente_id'              => 'required|exists:clientes,id',
            'paquete_id'              => 'nullable|exists:paquetes,id|required_without:productos',
            'productos'               => 'nullable|array|required_without:paquete_id',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad'    => 'required|integer|min:1',
            'descuento'               => 'nullable|numeric|min:0',
            'fecha_pedido'            => 'required|date',
            'fecha_entrega'           => 'nullable|date|after_or_equal:fecha_pedido',
            'direccion_entrega'       => 'required|string|max:255',
            'observaciones'           => 'nullable|string|max:1000',
        ], [
            'cliente_id.required'          => 'Seleccione un cliente',
            'paquete_id.required_without'  => 'Seleccione un paquete o agregue al menos un producto',
            'productos.required_without'   => 'Agregue al menos un producto o seleccione un paquete',
            'productos.*.cantidad.min'     => 'La cantidad debe ser al menos 1',
            'fecha_pedido.required'        => 'La fecha del pedido es obligatoria',
            'fecha_entrega.after_or_equal' => 'La fecha de entrega no puede ser anterior a la del pedido',
            'direccion_entrega.required'   => 'La direccion de entrega es obligatoria',
        ]);

        $productos = $request->input('productos', []);

        // crea el pedido y sus relaciones con productos y paquete
        $pedido = Pedido::registrar(
            $request->only(['cliente_id', 'fecha_pedido', 'fecha_entrega', 'direccion_entrega', 'observaciones', 'descuento']),
            $productos,
            $request->paquete_id
        );

        // ir al detalle del pedido realizado
        return redirect()->route('pedidos.show', $pedido->id)->with('success', 'Pedido registrado');
    }


    public function show(int $id)
    {
        // Buscamos el pedido
        $pedido = Pedido::with(['cliente', 'paquete', 'productos', 'pagos'])->findOrFail($id);

        return view('pedidos.show', compact('pedido'));
    }


    public function cambiarEstado(Request $request, int $id)
    {
        // El estado debe ser uno de los definidos
        $request->validate([
            'estado' => 'required|in:' . implode(',', Pedido::ESTADOS),
        ], [
            'estado.required' => 'Seleccione un estado',
            'estado.in'       => 'El estado no es valido',
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado actualizado');
    }
}
