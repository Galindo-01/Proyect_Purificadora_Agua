<x-app-layout>
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="h4 fw-bold mb-1">Gestión de Pagos</h2>
                <p class="text-muted small mb-0">Registro de abonos, cobros y control de saldos por pedido</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('pagos.estado') }}" class="btn btn-outline-primary">Estado de cuenta</a>
                <a href="{{ route('pagos.create', ['pedido_id' => request('pedido_id')]) }}" class="btn btn-primary">+
                    Registrar pago</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('pagos.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Pedido</label>
                        <select name="pedido_id" class="form-select">
                            <option value="">Todos los pedidos</option>
                            @foreach ($pedidos as $ped)
                                <option value="{{ $ped->id }}"
                                    {{ request('pedido_id') == $ped->id ? 'selected' : '' }}>
                                    {{ $ped->numero_pedido }} - {{ $ped->cliente->nombre ?? 'Cliente' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Desde</label>
                        <input type="date" name="desde" value="{{ request('desde') }}" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Hasta</label>
                        <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Método</label>
                        <select name="metodos[]" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($metodos as $metodo)
                                <option value="{{ $metodo }}"
                                    {{ in_array($metodo, (array) request('metodos', [])) ? 'selected' : '' }}>
                                    {{ $metodo }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Filtrar</button>
                        <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-{{ $resumen ? '3' : '12' }}">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <span class="text-muted small">Total cobrado (filtro actual)</span>
                        <h4 class="fw-bold text-success mb-0 mt-1">L {{ number_format($total_filtrado, 2) }}</h4>
                    </div>
                </div>
            </div>
            @if ($resumen)
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <span class="text-muted small">Total del pedido</span>
                            <h4 class="fw-bold mb-0 mt-1">L {{ number_format($resumen['total'], 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <span class="text-muted small">Total abonado</span>
                            <h4 class="fw-bold text-primary mb-0 mt-1">L {{ number_format($resumen['pagado'], 2) }}
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <span class="text-muted small">Saldo pendiente</span>
                            <h4 class="fw-bold text-danger mb-0 mt-1">L {{ number_format($resumen['saldo'], 2) }}</h4>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Método</th>
                            <th>Referencia</th>
                            <th class="text-end">Monto</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pagos as $pago)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y') }}</td>
                                <td class="fw-semibold text-primary">{{ $pago->pedido->numero_pedido ?? 'N/A' }}</td>
                                <td>{{ $pago->pedido->cliente->nombre ?? 'Sin cliente' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $pago->metodo_pago }}</span></td>
                                <td>{{ $pago->referencia ?: '-' }}</td>
                                <td class="text-end fw-bold text-success">L {{ number_format($pago->monto, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('pagos.edit', $pago) }}"
                                        class="btn btn-sm btn-outline-secondary">Editar</a>
                                    <form action="{{ route('pagos.destroy', $pago) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('¿Eliminar este pago?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No hay pagos registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($pagos->hasPages())
                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                    <small class="text-muted">Página {{ $pagos->currentPage() }} de {{ $pagos->lastPage() }}</small>
                    <div class="d-flex gap-2">
                        @if ($pagos->previousPageUrl())
                            <a href="{{ $pagos->previousPageUrl() }}"
                                class="btn btn-sm btn-outline-secondary">Anterior</a>
                        @endif
                        @if ($pagos->nextPageUrl())
                            <a href="{{ $pagos->nextPageUrl() }}"
                                class="btn btn-sm btn-outline-secondary">Siguiente</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
