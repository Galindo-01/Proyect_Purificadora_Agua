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

        // El formulario manda productos[id] = cantidad.
        // Lo convertimos a la lista que espera Pedido::registrar,
        // y solo dejamos productos activos que existan y con cantidad mayor a 0.
        $idsValidos = Producto::where('estado', true)->pluck('id')->all();
        $productos = [];

        foreach ($validated['productos'] ?? [] as $productoId => $cantidad) {
            if ((int) $cantidad > 0 && in_array((int) $productoId, $idsValidos)) {
                $productos[] = [
                    'producto_id' => (int) $productoId,
                    'cantidad'    => (int) $cantidad,
                ];
            }
        }

        if (empty($validated['paquete_id']) && empty($productos)) {
            return back()
                ->withErrors(['pedido' => 'Debes seleccionar un paquete o indicar la cantidad de al menos un producto suelto.'])
                ->withInput();
        }

        $pedido = DB::transaction(function () use ($validated, $productos) {
            // Si el correo ya existe, usamos ese cliente SIN modificar sus datos
            $cliente = Cliente::firstOrCreate(
                ['correo_electronico' => $validated['correo_electronico']],
                [
                    'nombre'         => $validated['nombre'],
                    'tipo_cliente'   => $validated['tipo_cliente'],
                    'identidad'      => $validated['identidad'] ?? null,
                    'telefono'       => $validated['telefono'],
                    'direccion'      => $validated['direccion'],
                    'nombre_empresa' => $validated['tipo_cliente'] === 'Empresa'
                        ? ($validated['nombre_empresa'] ?? null)
                        : null,
                    'estado'         => true,
                ]
            );

            // Mismo método que usa el empleado en el sistema
            return Pedido::registrar(
                [
                    'cliente_id'        => $cliente->id,
                    'fecha_entrega'     => $validated['fecha_entrega'] ?? null,
                    'direccion_entrega' => $validated['direccion_entrega'],
                    'observaciones'     => $validated['observaciones'] ?? null,
                ],
                $productos,
                $validated['paquete_id'] ?? null
            );
        });

        return redirect('/#cotizacion')->with(
            'cotizacion_enviada',
            "¡Pedido {$pedido->numero_pedido} registrado con éxito! Total estimado: L " . number_format($pedido->total, 2) . ". Nos pondremos en contacto contigo pronto."
        );
    }
}
