<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Producto;
use Illuminate\Http\Request;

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
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'tipo_cliente' => ['required', 'in:Persona,Empresa'],
            'telefono' => ['required', 'string', 'max:30'],
            'correo' => ['required', 'email', 'max:120'],
            'interes' => ['required', 'string', 'max:120'],
            'mensaje' => ['required', 'string', 'max:1000'],
        ], [
            'nombre.required' => 'Por favor ingresa tu nombre o el de tu empresa.',
            'tipo_cliente.required' => 'Selecciona si eres cliente residencial o empresa.',
            'telefono.required' => 'Ingresa un número de teléfono de contacto.',
            'correo.required' => 'Ingresa un correo electrónico válido.',
            'correo.email' => 'El formato del correo electrónico no es válido.',
            'interes.required' => 'Selecciona la presentación o paquete de tu interés.',
            'mensaje.required' => 'Escribe los detalles de tu solicitud o cotización.',
        ]);

        return redirect('/#cotizacion')->with(
            'cotizacion_enviada',
            '¡Gracias! Hemos recibido tu solicitud de información. Nos pondremos en contacto contigo muy pronto.'
        );
    }
}