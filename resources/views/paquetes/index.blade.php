<x-app-layout>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Gestión de Paquetes Comerciales</h1>
            <p class="text-secondary small mb-0">Administración de combos de agua purificada y productos incluidos</p>
        </div>
        <a href="{{ route('paquetes.create') }}" class="btn btn-primary">
            + Nuevo paquete
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('paquetes.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="buscar" class="form-label small fw-semibold">Buscar por nombre</label>
                    <input type="text" id="buscar" name="buscar" class="form-control"
                           placeholder="Ej. Hogar familiar o Oficina" value="{{ request('buscar') }}">
                </div>

                <div class="col-12 col-md-3">
                    <label for="duracion" class="form-label small fw-semibold">Duración / Frecuencia</label>
                    <select id="duracion" name="duracion" class="form-select">
                        <option value="">Todas</option>
                        <option value="Único" {{ request('duracion') === 'Único' ? 'selected' : '' }}>Único</option>
                        <option value="Semanal" {{ request('duracion') === 'Semanal' ? 'selected' : '' }}>Semanal</option>
                        <option value="Quincenal" {{ request('duracion') === 'Quincenal' ? 'selected' : '' }}>Quincenal</option>
                        <option value="Mensual" {{ request('duracion') === 'Mensual' ? 'selected' : '' }}>Mensual</option>
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label for="estado" class="form-label small fw-semibold">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filtrar</button>
                    @if (request()->hasAny(['buscar', 'duracion', 'estado']))
                        <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Productos incluidos</th>
                        <th>Duración</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paquetes as $paquete)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">{{ $paquete->nombre }}</div>
                                @if ($paquete->descripcion)
                                    <div class="text-muted small text-truncate" style="max-width: 240px;">
                                        {{ $paquete->descripcion }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @forelse ($paquete->productos as $producto)
                                    <span class="badge text-bg-light border text-dark mb-1">
                                        {{ $producto->pivot->cantidad }}x {{ $producto->nombre }}
                                    </span>
                                @empty
                                    <span class="text-muted small">Sin productos asignados</span>
                                @endforelse
                            </td>
                            <td>{{ $paquete->duracion ?: 'No definida' }}</td>
                            <td class="fw-semibold text-primary">L {{ number_format($paquete->precio, 2) }}</td>
                            <td>
                                @if ($paquete->estado)
                                    <span class="badge text-bg-success">Activo</span>
                                @else
                                    <span class="badge text-bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('paquetes.show', $paquete) }}" class="btn btn-outline-secondary">Ver</a>
                                    <a href="{{ route('paquetes.edit', $paquete) }}" class="btn btn-outline-primary">Editar</a>
                                    <form action="{{ route('paquetes.destroy', $paquete) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este paquete comercial?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger rounded-start-0">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No se encontraron paquetes comerciales registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $paquetes->links() }}
    </div>
</x-app-layout>