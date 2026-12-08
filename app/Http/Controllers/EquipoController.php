<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipo::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('codigo', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $equipos = $query->latest()->paginate(10)->withQueryString();

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        return view('equipos.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validarEquipo($request);

        Equipo::create($validated);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        return view('equipos.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        return view('equipos.edit', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $validated = $this->validarEquipo($request, $equipo->id);

        $equipo->update($validated);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }

    private function validarEquipo(Request $request, ?int $equipoId = null): array
    {
        return $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipos', 'codigo')->ignore($equipoId),
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'fecha_adquisicion' => ['nullable', 'date'],
            'cantidad_total' => ['required', 'integer', 'min:1'],
            'cantidad_disponible' => ['required', 'integer', 'min:0', 'lte:cantidad_total'],
            'estado' => ['required', 'string', 'in:Activo,En mantenimiento,Fuera de servicio'],
        ], [
            'codigo.unique' => 'Este código de equipo ya está registrado.',
            'cantidad_disponible.lte' => 'La cantidad disponible no puede ser mayor que la cantidad total.',
            'cantidad_total.min' => 'La cantidad total debe ser al menos 1.',
            'cantidad_disponible.min' => 'La cantidad disponible no puede ser negativa.',
        ]);
    }
}