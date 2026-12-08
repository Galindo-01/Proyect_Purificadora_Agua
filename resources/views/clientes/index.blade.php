<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Gestión de Clientes</h1>
                <small class="text-muted">Personas y empresas que realizan pedidos de agua purificada</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearCliente">
                + Nuevo cliente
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


    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('clientes.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="buscar" class="form-label small fw-semibold">Buscar por nombre, identidad o empresa</label>
                    <input type="text" id="buscar" name="buscar" class="form-control"
                           value="{{ request('buscar') }}">
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label for="tipo_cliente" class="form-label small fw-semibold">Tipo</label>
                    <select id="tipo_cliente" name="tipo_cliente" class="form-select">
                        <option value="">Todos</option>
                        <option value="Persona" @selected(request('tipo_cliente') == 'Persona')>Persona</option>
                        <option value="Empresa" @selected(request('tipo_cliente') == 'Empresa')>Empresa</option>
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

                <div class="col-12 col-md-2">
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="con_pedidos" value="1"
                               id="con_pedidos" @checked(request('con_pedidos'))>
                        <label for="con_pedidos" class="form-check-label small">Solo con pedidos</label>
                    </div>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filtrar</button>
                    @if (request()->hasAny(['buscar', 'tipo_cliente', 'estado', 'con_pedidos']))
                        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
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
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Teléfono</th>
                        <th class="text-center">Pedidos</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $cliente)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">{{ $cliente->nombre }}</div>
                                @if ($cliente->nombre_empresa)
                                    <small class="text-muted d-block">{{ $cliente->nombre_empresa }}</small>
                                @endif
                            </td>
                            <td>{{ $cliente->tipo_cliente }}</td>
                            <td>{{ $cliente->telefono }}</td>
                            <td class="text-center fw-semibold">{{ $cliente->pedidos_count }}</td>
                            <td>
                                <span class="badge {{ $cliente->estado ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $cliente->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    @if (Route::has('pedidos.index'))
                                        <a href="{{ route('pedidos.index', ['cliente_id' => $cliente->id]) }}" class="btn btn-outline-secondary">
                                        Pedidos
                                        </a>
                                    @endif
                                    <button type="button" class="btn btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#update{{ $cliente->id }}">
                                        Editar
                                    </button>
                                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar a {{ $cliente->nombre }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No hay clientes con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clientes->hasPages())
            <div class="card-footer bg-white">
                {{ $clientes->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>


    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf
        <div class="modal fade" id="crearCliente" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Nuevo cliente</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @include('clientes.campos', ['cliente' => null])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>


    @foreach ($clientes as $cliente)
        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal fade" id="update{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Editar cliente</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @include('clientes.campos', ['cliente' => $cliente])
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
