<x-app-layout>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 fw-bold mb-0">Panel de Control - AGUA DAGAL</h2>
            <span class="badge bg-primary fs-6">Resumen General</span>
        </div>

        {{-- estas son las tarjetas de indicadores --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Total de clientes</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold mb-0">{{ $clientes }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Total de pedidos</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold mb-0">{{ $pedidos }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Pedidos pendientes</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold text-warning mb-0">{{ $pendientes }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Pedidos en distribución</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold text-info mb-0">{{ $distribucion }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Ingresos recibidos</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold text-success mb-0">L {{ number_format($ingresos, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Saldo pendiente</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold text-danger mb-0">L {{ number_format($saldo, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Productos activos</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold mb-0">{{ $productos_activos }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Productos con stock</div>
                    <div class="card-body">
                        <p class="fs-3 fw-bold mb-0">{{ $productos_stock }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráficas --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Pedidos por mes</div>
                    <div class="card-body">
                        <canvas id="chartPedidosMes"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Ingresos por mes (L)</div>
                    <div class="card-body">
                        <canvas id="chartIngresosMes"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Pedidos por estado</div>
                    <div class="card-body">
                        <canvas id="chartPedidosEstado"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- las tablas de resumen --}}
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Top 5 clientes con más pedidos</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Cliente</th>
                                    <th class="text-end">Pedidos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($top_clientes as $cliente)
                                    <tr>
                                        <td>{{ $cliente->nombre_empresa ?: $cliente->nombre }}</td>
                                        <td class="text-end">{{ $cliente->pedidos_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Sin registros</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Top 5 productos más vendidos</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-end">Unidades</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($productos_vendidos as $producto)
                                    <tr>
                                        <td>{{ $producto->nombre }}</td>
                                        <td class="text-end">{{ $producto->unidades ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Sin registros</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Últimos 5 pedidos</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Fecha</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($ultimos_pedidos as $pedido)
                                        <tr>
                                            <td>{{ $pedido->cliente?->nombre_empresa ?: ($pedido->cliente?->nombre ?? 'Sin cliente') }}</td>
                                            <td>{{ $pedido->fecha_pedido ? \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') : 'N/A' }}</td>
                                            <td>L {{ number_format($pedido->total, 2) }}</td>
                                            <td><span class="badge bg-secondary">{{ $pedido->estado }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Sin pedidos</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const meses = @json($meses);
            const pedidosPorMes = @json($pedidos_por_mes);
            const ingresosPorMes = @json($ingresos_por_mes);
            const estados = @json($estados);
            const estadosTotal = @json($estados_total);

            new Chart(document.getElementById('chartPedidosMes'), {
                type: 'bar',
                data: {
                    labels: meses,
                    datasets: [{
                        label: 'Pedidos',
                        data: pedidosPorMes,
                        backgroundColor: 'rgba(13, 110, 253, 0.8)'
                    }]
                },
                options: { responsive: true }
            });

            new Chart(document.getElementById('chartIngresosMes'), {
                type: 'line',
                data: {
                    labels: meses,
                    datasets: [{
                        label: 'Ingresos (L)',
                        data: ingresosPorMes,
                        borderColor: 'rgba(25, 135, 84, 0.9)',
                        backgroundColor: 'rgba(25, 135, 84, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: { responsive: true }
            });

            new Chart(document.getElementById('chartPedidosEstado'), {
                type: 'doughnut',
                data: {
                    labels: estados,
                    datasets: [{
                        label: 'Pedidos',
                        data: estadosTotal,
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.85)',
                            'rgba(13, 202, 240, 0.85)',
                            'rgba(25, 135, 84, 0.85)',
                            'rgba(220, 53, 69, 0.85)',
                            'rgba(108, 117, 125, 0.85)'
                        ]
                    }]
                },
                options: { responsive: true }
            });
        });
    </script>
</x-app-layout>