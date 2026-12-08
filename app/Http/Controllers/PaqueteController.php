<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Producto;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $query = Paquete::with('productos')->latest();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('duracion')) {
            $query->where('duracion', $request->duracion);
        }

        if ($request->filled('estado') && $request->estado !== '') {
            $query->where('estado', $request->estado);
        }

        $paquetes = $query->paginate(10)->withQueryString();

        return view('paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)->orderBy('nombre')->get();

        return view('paquetes.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'duracion' => ['nullable', 'string', 'max:100'],
            'estado' => ['required', 'boolean'],
        ], [
            'nombre.required' => 'El nombre del paquete es obligatorio.',
            'precio.required' => 'El precio del paquete es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
        ]);

        $paquete = Paquete::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'duracion' => $request->duracion,
            'estado' => $request->boolean('estado'),
        ]);

        $syncData = [];
        if ($request->has('productos')) {
            foreach ($request->productos as $productoId => $datos) {
                if (isset($datos['seleccionado']) && $datos['seleccionado'] == '1') {
                    $cantidad = isset($datos['cantidad']) && (int) $datos['cantidad'] > 0
                        ? (int) $datos['cantidad']
                        : 1;
                    $syncData[$productoId] = ['cantidad' => $cantidad];
                }
            }
        }

        $paquete->productos()->sync($syncData);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete comercial creado correctamente.');
    }

    public function show(Paquete $paquete)
    {
        $paquete->load('productos');

        return view('paquetes.show', compact('paquete'));
    }

    public function edit(Paquete $paquete)
    {
        $paquete->load('productos');
        $productos = Producto::where('estado', true)->orderBy('nombre')->get();

        return view('paquetes.edit', compact('paquete', 'productos'));
    }

    public function update(Request $request, Paquete $paquete)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'duracion' => ['nullable', 'string', 'max:100'],
            'estado' => ['required', 'boolean'],
        ], [
            'nombre.required' => 'El nombre del paquete es obligatorio.',
            'precio.required' => 'El precio del paquete es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
        ]);

        $paquete->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'duracion' => $request->duracion,
            'estado' => $request->boolean('estado'),
        ]);

        $syncData = [];
        if ($request->has('productos')) {
            foreach ($request->productos as $productoId => $datos) {
                if (isset($datos['seleccionado']) && $datos['seleccionado'] == '1') {
                    $cantidad = isset($datos['cantidad']) && (int) $datos['cantidad'] > 0
                        ? (int) $datos['cantidad']
                        : 1;
                    $syncData[$productoId] = ['cantidad' => $cantidad];
                }
            }
        }

        $paquete->productos()->sync($syncData);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete comercial actualizado correctamente.');
    }

    public function destroy(Paquete $paquete)
    {
        if ($paquete->pedidos()->count() > 0) {
            return redirect()->route('paquetes.index')
                ->with('error', 'No se puede eliminar este paquete porque ya tiene pedidos registrados.');
        }

        $paquete->delete();

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete comercial eliminado correctamente.');
    }
}