<x-app-layout>
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="h4 fw-bold mb-1">Estado de Cuenta de Pedidos</h2>
                <p class="text-muted small mb-0">Control de pedidos solventes y saldos pendientes</p>
            </div>
            <div class="btn-group">
                <a href="{{ route('pagos.estado', ['filtro' => 'todos']) }}"
                    class="btn btn-sm {{ $filtro === 'todos' ? 'btn-primary' : 'btn-outline-primary' }}">Todos</a>
                <a href="{{ route('pagos.estado', ['filtro' => 'pendientes']) }}"
                    class="btn btn-sm {{ $filtro === 'pendientes' ? 'btn-primary' : 'btn-outline-primary' }}">Con
                    saldo</a>
                <a href="{{ route('pagos.estado', ['filtro' => 'pagados']) }}"
                    class="btn btn-sm {{ $filtro === 'pagados' ? 'btn-primary' : 'btn-outline-primary' }}">Pagados</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Pagado</th>
                            <th class="text-end">Saldo</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pedidos as $ped)
                            @php
                                $pagado = (float) ($ped->total_pagado ?? 0);
                                $saldo = round($ped->total - $pagado, 2);
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $ped->numero_pedido }}</td>
                                <td>{{ $ped->cliente->nombre ?? 'Sin cliente' }}</td>
                                <td class="text-end">L {{ number_format($ped->total, 2) }}</td>
                                <td class="text-end text-success">L {{ number_format($pagado, 2) }}</td>
                                <td class="text-end fw-bold {{ $saldo > 0 ? 'text-danger' : 'text-muted' }}">L
                                    {{ number_format($saldo, 2) }}</td>
                                <td>
                                    @if ($saldo <= 0)
                                        <span class="badge bg-success">Pagado</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($saldo > 0)
                                        <a href="{{ route('pagos.create', ['pedido_id' => $ped->id]) }}"
                                            class="btn btn-sm btn-primary">Abonar</a>
                                    @else
                                        <a href="{{ route('pagos.index', ['pedido_id' => $ped->id]) }}"
                                            class="btn btn-sm btn-outline-secondary">Ver pagos</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No hay pedidos en este filtro.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
