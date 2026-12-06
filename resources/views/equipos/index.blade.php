<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Gestión de Equipos</h1>
                <small class="text-muted">Control de maquinaria, filtros, bombas y dispensadores de la planta</small>
            </div>
            <a href="{{ route('equipos.create') }}" class="btn btn-primary">
                + Nuevo equipo
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    {{-- Filtros de búsqueda --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('equipos.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="buscar" class="form-label small fw-semibold">Buscar por código o nombre</label>
                    <input type="text" id="buscar" name="buscar" class="form-control"
                           placeholder="Ej. EQ-001 o Filtro" value="{{ request('buscar') }}">
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label for="categoria" class="form-label small fw-semibold">Categoría</label>
                    <select id="categoria" name="categoria" class="form-select">
                        <option value="">Todas</option>
                        @foreach (['Dispensador', 'Filtro', 'Bomba', 'Enfriador'] as $cat)
                            <option value="{{ $cat }}" {{ request('categoria') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label for="estado" class="form-label small fw-semibold">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach (['Activo', 'En mantenimiento', 'Fuera de servicio'] as $est)
                            <option value="{{ $est }}" {{ request('estado') === $est ? 'selected' : '' }}>
                                {{ $est }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filtrar</button>
                    @if (request()->hasAny(['buscar', 'categoria', 'estado']))
                        <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla de equipos --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th class="text-center">Disponibles / Total</th>
                        <th>Adquisición</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipos as $equipo)
                        <tr>
                            <td class="fw-semibold text-primary">{{ $equipo->codigo }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $equipo->nombre }}</div>
                                @if ($equipo->descripcion)
                                    <small class="text-muted d-block text-truncate" style="max-width: 240px;">
                                        {{ $equipo->descripcion }}
                                    </small>
                                @endif
                            </td>
                            <td>{{ $equipo->categoria }}</td>
                            <td class="text-center">
                                <span class="fw-semibold">{{ $equipo->cantidad_disponible }}</span> / {{ $equipo->cantidad_total }}
                            </td>
                            <td>
                                {{ $equipo->fecha_adquisicion ? $equipo->fecha_adquisicion->format('d/m/Y') : 'Sin fecha' }}
                            </td>
                            <td>
                                @php
                                    $badgeClass = match ($equipo->estado) {
                                        'Activo' => 'text-bg-success',
                                        'En mantenimiento' => 'text-bg-warning',
                                        default => 'text-bg-danger',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $equipo->estado }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-outline-secondary">
                                        Ver
                                    </a>
                                    <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-outline-primary">
                                        Editar
                                    </a>
                                    <form action="{{ route('equipos.destroy', $equipo) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar el equipo {{ $equipo->codigo }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No hay equipos registrados con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($equipos->hasPages())
            <div class="card-footer bg-white">
                {{ $equipos->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</x-app-layout>

