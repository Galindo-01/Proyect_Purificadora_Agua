<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Producto::query();

        // Buscar por nombre
        if ($request->filled('buscar')) {
            $consulta->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        // Filtrar por categoria
        if ($request->filled('categoria')) {
            $consulta->where('categoria', $request->categoria);
        }

        // Filtrar por estado (1 = Activo, 0 = Inactivo)
        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        // Solo productos con existencia baja
        if ($request->filled('stock_bajo')) {
            $consulta->whereColumn('existencia', '<=', 'stock_minimo');
        }

        // Ordenar por precio o por nombre
        if ($request->orden === 'precio') {
            $consulta->orderBy('precio_venta');
        } else {
            $consulta->orderBy('nombre');
        }

        $productos = $consulta->paginate(10)->withQueryString();

        // Para el select de categorias
        $categorias = Producto::select('categoria')->distinct()->pluck('categoria');

        return view('productos.index', compact('productos', 'categorias'));
    }

    private function reglas(): array
    {
        return [
            'nombre'           => 'required|string|min:3|max:255',
            'categoria'        => 'required|string|max:100',
            'descripcion'      => 'nullable|string',
            'capacidad_litros' => 'required|numeric|gt:0',
            'precio_venta'     => 'required|numeric|min:0',
            'costo_produccion' => 'required|numeric|min:0',
            'existencia'       => 'required|integer|min:0',
            'stock_minimo'     => 'required|integer|min:0',
            'estado'           => 'required|boolean',
        ];
    }

    private function mensajes(): array
    {
        return [
            'nombre.required'           => 'El campo nombre es obligatorio',
            'nombre.min'                => 'El nombre debe tener al menos 3 caracteres',
            'categoria.required'        => 'El campo categoria es obligatorio',
            'capacidad_litros.required' => 'La capacidad en litros es obligatoria',
            'capacidad_litros.gt'       => 'La capacidad debe ser mayor a 0',
            'precio_venta.required'     => 'El precio de venta es obligatorio',
            'precio_venta.min'          => 'El precio no puede ser negativo',
            'costo_produccion.required' => 'El costo de produccion es obligatorio',
            'existencia.required'       => 'La existencia es obligatoria',
            'existencia.integer'        => 'La existencia debe ser un numero entero',
            'stock_minimo.required'     => 'El stock minimo es obligatorio',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());
        Producto::create($validated);

        return redirect()->route('productos.index')->with('success', 'Producto registrado');
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());
        $producto->update($validated);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado');
    }

    public function destroy(Producto $producto)
    {
        // No borrar si ya esta en pedidos o paquetes
        if ($producto->pedidos()->exists() || $producto->paquetes()->exists()) {
            return redirect()->route('productos.index')
                ->with('error', 'No se puede eliminar: el producto esta en pedidos o paquetes. Cambielo a inactivo.');
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado');
    }
}
