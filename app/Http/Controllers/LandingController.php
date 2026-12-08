<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        $productos = Producto::where('estado', true)
            ->orderBy('precio_venta', 'asc')
            ->get();

        $paquetes = Paquete::with('productos')
            ->where('estado', true)
            ->get();

        return view('landing-page.landing', compact('productos', 'paquetes'));
    }

    public function enviarCotizacion(Request $request)
    {
        $validated = $request->validate([
            // Datos del cliente
            'nombre' => ['required', 'string', 'max:120'],
            'tipo_cliente' => ['required', 'in:Persona,Empresa'],
            'telefono' => ['required', 'string', 'max:30'],
            'correo_electronico' => ['required', 'email', 'max:120'],
            'direccion' => ['required', 'string', 'max:255'],
            'identidad' => ['nullable', 'string', 'max:30'],
            'nombre_empresa' => ['required_if:tipo_cliente,Empresa', 'nullable', 'string', 'max:120'],

            // Datos del pedido
            'paquete_id' => ['nullable', 'exists:paquetes,id'],
            'productos' => ['nullable', 'array'],
            'productos.*' => ['nullable', 'integer', 'min:0', 'max:500'],
            'direccion_entrega' => ['required', 'string', 'max:255'],
            'fecha_entrega' => ['nullable', 'date', 'after_or_equal:today'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ], [
            'nombre.required' => 'Por favor ingresa tu nombre completo.',
            'tipo_cliente.required' => 'Selecciona si eres Persona o Empresa.',
            'telefono.required' => 'Ingresa un número de teléfono de contacto.',
            'correo_electronico.required' => 'Ingresa un correo electrónico válido.',
            'correo_electronico.email' => 'El formato del correo electrónico no es válido.',
            'direccion.required' => 'Ingresa tu dirección principal.',
            'nombre_empresa.required_if' => 'Ingresa el nombre de la empresa.',
            'direccion_entrega.required' => 'Indica la dirección donde se entregará el pedido.',
            'fecha_entrega.after_or_equal' => 'La fecha de entrega no puede ser anterior a hoy.',
        ]);

        
        $cantidadesSeleccionadas = collect($validated['productos'] ?? [])
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        
        if (empty($validated['paquete_id']) && $cantidadesSeleccionadas->isEmpty()) {
            return back()
                ->withErrors(['pedido' => 'Debes seleccionar un paquete o indicar la cantidad de al menos un producto suelto.'])
                ->withInput();
        }

        $pedidoCreado = DB::transaction(function () use ($validated, $cantidadesSeleccionadas) {
           
            $cliente = Cliente::updateOrCreate(
                ['correo_electronico' => $validated['correo_electronico']],
                [
                    'nombre' => $validated['nombre'],
                    'tipo_cliente' => $validated['tipo_cliente'],
                    'identidad' => $validated['identidad'] ?? null,
                    'telefono' => $validated['telefono'],
                    'direccion' => $validated['direccion'],
                    'nombre_empresa' => $validated['tipo_cliente'] === 'Empresa'
                        ? ($validated['nombre_empresa'] ?? null)
                        : null,
                    'estado' => true,
                ]
            );

            
            $subtotal = 0;

            if (!empty($validated['paquete_id'])) {
                $paquete = Paquete::findOrFail($validated['paquete_id']);
                $subtotal += (float) $paquete->precio;
            }

            $productosDb = Producto::whereIn('id', $cantidadesSeleccionadas->keys())->get()->keyBy('id');
            $pivotData = [];

            foreach ($cantidadesSeleccionadas as $productoId => $cantidad) {
                if (isset($productosDb[$productoId])) {
                    $producto = $productosDb[$productoId];
                    $precioUnitario = (float) $producto->precio_venta;
                    $lineaSubtotal = round($precioUnitario * $cantidad, 2);

                    $subtotal += $lineaSubtotal;
                    $pivotData[$productoId] = [
                        'cantidad' => $cantidad,
                        'precio_unitario' => $precioUnitario,
                        'subtotal' => $lineaSubtotal,
                    ];
                }
            }

            $siguienteNumero = (Pedido::max('id') ?? 0) + 1;
            $numeroPedido = 'PED-' . now()->format('Ymd') . '-' . str_pad((string) $siguienteNumero, 4, '0', STR_PAD_LEFT);

           
            $pedido = Pedido::create([
                'cliente_id' => $cliente->id,
                'paquete_id' => $validated['paquete_id'] ?? null,
                'numero_pedido' => $numeroPedido,
                'fecha_pedido' => now()->toDateString(),
                'fecha_entrega' => $validated['fecha_entrega'] ?? null,
                'direccion_entrega' => $validated['direccion_entrega'],
                'subtotal' => round($subtotal, 2),
                'descuento' => 0,
                'total' => round($subtotal, 2),
                'estado' => 'Pendiente',
                'observaciones' => $validated['observaciones'] ?? null,
            ]);

            if (!empty($pivotData)) {
                $pedido->productos()->attach($pivotData);
            }

            return $pedido;
        });

        return redirect('/#cotizacion')->with(
            'cotizacion_enviada',
            "¡Pedido {$pedidoCreado->numero_pedido} registrado con éxito! Total estimado: L " . number_format($pedidoCreado->total, 2) . ". Nos pondremos en contacto contigo pronto."
        );
    }
}