<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = Cliente::withCount('pedidos')
            ->when($request->buscar, fn ($q, $b) => $q->where(function ($q) use ($b) {
                $q->where('nombre', 'like', "%$b%")
                  ->orWhere('identidad', 'like', "%$b%")
                  ->orWhere('nombre_empresa', 'like', "%$b%");
            }))
            ->when($request->tipo_cliente, fn ($q, $t) => $q->where('tipo_cliente', $t))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->when($request->con_pedidos, fn ($q) => $q->whereHas('pedidos'))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    private function reglas(): array
    {
        return [
            'nombre'             => 'required|string|min:3|max:255',
            'tipo_cliente'       => 'required|in:Persona,Empresa',
            'identidad'          => 'nullable|string|max:20',
            'telefono'           => 'required|string|min:8|max:20',
            'correo_electronico' => 'required|email|max:255',
            'direccion'          => 'required|string|max:255',
            'nombre_empresa'     => 'required_if:tipo_cliente,Empresa|nullable|string|max:255',
            'estado'             => 'required|boolean',
        ];
    }

    private function mensajes(): array
    {
        return [
            'nombre.required'             => 'El campo nombre es obligatorio',
            'nombre.min'                  => 'El nombre debe tener al menos 3 caracteres',
            'tipo_cliente.required'       => 'Seleccione el tipo de cliente',
            'telefono.required'           => 'El campo telefono es obligatorio',
            'telefono.min'                => 'El telefono debe tener al menos 8 caracteres',
            'correo_electronico.required' => 'El campo correo es obligatorio',
            'correo_electronico.email'    => 'El correo no tiene un formato valido',
            'direccion.required'          => 'El campo direccion es obligatorio',
            'nombre_empresa.required_if'  => 'El nombre de la empresa es obligatorio para clientes tipo Empresa',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());
        Cliente::create($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado');
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());
        $cliente->update($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->pedidos()->exists()) {
            return back()->with('error', 'No se puede eliminar: el cliente tiene pedidos. Cambielo a inactivo.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado');
    }
}
