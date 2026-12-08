<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Gestión de Pedidos</h1>
                <small class="text-muted">Pedidos de clientes, estado de entrega y saldos pendientes</small>
            </div>
            <a href="{{ route('pedidos.create') }}" class="btn btn-primary">
                + Nuevo pedido
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pedidos.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="cliente_id" class="form-label small fw-semibold">Cliente</label>
                    <select id="cliente_id" name="cliente_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(request('cliente_id') == $cliente->id)>
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="desde" class="form-label small fw-semibold">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control" value="{{ request('desde') }}">
                </div>

                <div class="col-6 col-md-2">
                    <label for="hasta" class="form-label small fw-semibold">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control" value="{{ request('hasta') }}">
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label for="estado" class="form-label small fw-semibold">Estado</label>
                    <select id="estado" name="estados[]" class="form-select">
                        <option value="">Todos</option>
                        @foreach (\App\Models\Pedido::ESTADOS as $est)
                            <option value="{{ $est }}" @selected(in_array($est, request('estados', [])))>{{ $est }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-1">
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="pendientes_entrega" value="1"
                               id="pendientes_entrega" @checked(request('pendientes_entrega'))>
                        <label for="pendientes_entrega" class="form-check-label small">Sin entregar</label>
                    </div>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filtrar</button>
                    @if (request()->hasAny(['cliente_id', 'desde', 'hasta', 'estados', 'pendientes_entrega']))
                        <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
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
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Entrega</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Pagado</th>
                        <th class="text-end">Saldo</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pedidos as $pedido)
                        @php
                            $badgeClass = match ($pedido->estado) {
                                'Pendiente'       => 'text-bg-warning',
                                'Confirmado'      => 'text-bg-info',
                                'En preparación'  => 'text-bg-primary',
                                'En distribución' => 'text-bg-primary',
                                'Entregado'       => 'text-bg-success',
                                default           => 'text-bg-danger',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold text-primary">{{ $pedido->numero_pedido }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $pedido->cliente->nombre }}</div>
                                <small class="text-muted d-block text-truncate" style="max-width: 220px;">
                                    {{ $pedido->direccion_entrega }}
                                </small>
                            </td>
                            <td>{{ $pedido->fecha_pedido->format('d/m/Y') }}</td>
                            <td>{{ $pedido->fecha_entrega ? $pedido->fecha_entrega->format('d/m/Y') : 'Sin fecha' }}</td>
                            <td class="text-end fw-semibold">L {{ number_format($pedido->total, 2) }}</td>
                            <td class="text-end">L {{ number_format($pedido->total_pagado, 2) }}</td>
                            <td class="text-end {{ $pedido->saldo_pendiente > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                L {{ number_format($pedido->saldo_pendiente, 2) }}
                            </td>
                            <td><span class="badge {{ $badgeClass }}">{{ $pedido->estado }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('pedidos.show', $pedido->id) }}" class="btn btn-sm btn-outline-secondary">
                                    Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                No hay pedidos con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pedidos->hasPages())
            <div class="card-footer bg-white">
                {{ $pedidos->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</x-app-layout>
