<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Gestión de Productos</h1>
                <small class="text-muted">Presentaciones de agua purificada, precios y existencias</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearProducto">
                + Nuevo producto
            </button>
        </div>
    </x-slot>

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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('productos.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="buscar" class="form-label small fw-semibold">Buscar por nombre</label>
                    <input type="text" id="buscar" name="buscar" class="form-control"
                           value="{{ request('buscar') }}">
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label for="categoria" class="form-label small fw-semibold">Categoría</label>
                    <select id="categoria" name="categoria" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat }}" @selected(request('categoria') == $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label for="estado" class="form-label small fw-semibold">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" @selected(request('estado') === '1')>Activo</option>
                        <option value="0" @selected(request('estado') === '0')>Inactivo</option>
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label for="orden" class="form-label small fw-semibold">Ordenar por</label>
                    <select id="orden" name="orden" class="form-select">
                        <option value="">Nombre</option>
                        <option value="precio" @selected(request('orden') == 'precio')>Precio</option>
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-1">
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="stock_bajo" value="1"
                               id="stock_bajo" @checked(request('stock_bajo'))>
                        <label for="stock_bajo" class="form-check-label small">Stock bajo</label>
                    </div>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filtrar</button>
                    @if (request()->hasAny(['buscar', 'categoria', 'estado', 'orden', 'stock_bajo']))
                        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Capacidad</th>
                        <th>Precio</th>
                        <th class="text-center">Existencia / Mínimo</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        @php $stockBajo = $producto->existencia <= $producto->stock_minimo; @endphp
                        <tr class="{{ $stockBajo ? 'table-warning' : '' }}">
                            <td>
                                <div class="fw-semibold text-dark">{{ $producto->nombre }}</div>
                                @if ($producto->descripcion)
                                    <small class="text-muted d-block text-truncate" style="max-width: 240px;">
                                        {{ $producto->descripcion }}
                                    </small>
                                @endif
                            </td>
                            <td>{{ $producto->categoria }}</td>
                            <td>{{ $producto->capacidad_litros }} L</td>
                            <td class="fw-semibold">L {{ number_format($producto->precio_venta, 2) }}</td>
                            <td class="text-center">
                                <span class="fw-semibold">{{ $producto->existencia }}</span> / {{ $producto->stock_minimo }}
                                @if ($stockBajo)
                                    <span class="badge text-bg-danger ms-1">Bajo</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $producto->estado ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $producto->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#update{{ $producto->id }}">
                                        Editar
                                    </button>
                                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar {{ $producto->nombre }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No hay productos con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($productos->hasPages())
            <div class="card-footer bg-white">
                {{ $productos->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Modal: crear --}}
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <div class="modal fade" id="crearProducto" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Nuevo producto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @include('productos.campos', ['producto' => null])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Modales: editar (uno por producto) --}}
    @foreach ($productos as $producto)
        <form action="{{ route('productos.update', $producto->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal fade" id="update{{ $producto->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Editar producto</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @include('productos.campos', ['producto' => $producto])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endforeach
</x-app-layout>
