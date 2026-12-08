<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Pedido {{ $pedido->numero_pedido }}</h1>
                <small class="text-muted">Registrado el {{ $pedido->fecha_pedido->format('d/m/Y') }}</small>
            </div>
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">
                Volver a pedidos
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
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

    <div class="row g-4">

        <div class="col-12 col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Cliente y entrega</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Cliente</small>
                            <div class="fw-semibold">{{ $pedido->cliente->nombre }}</div>
                            @if ($pedido->cliente->nombre_empresa)
                                <small class="text-muted">{{ $pedido->cliente->nombre_empresa }}</small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Contacto</small>
                            <div>{{ $pedido->cliente->telefono }}</div>
                            <small class="text-muted">{{ $pedido->cliente->correo_electronico }}</small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Dirección de entrega</small>
                            <div>{{ $pedido->direccion_entrega }}</div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Fecha de entrega</small>
                            <div>{{ $pedido->fecha_entrega ? $pedido->fecha_entrega->format('d/m/Y') : 'Sin fecha' }}</div>
                        </div>
                        @if ($pedido->paquete)
                            <div class="col-md-6">
                                <small class="text-muted d-block">Paquete</small>
                                <div class="fw-semibold">{{ $pedido->paquete->nombre }}</div>
                            </div>
                        @endif
                        @if ($pedido->observaciones)
                            <div class="col-12">
                                <small class="text-muted d-block">Observaciones</small>
                                <div>{{ $pedido->observaciones }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>


            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body pb-0">
                    <h2 class="h6 fw-bold mb-3">Productos del pedido</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio unitario</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pedido->productos as $producto)
                                <tr>
                                    <td class="fw-semibold">{{ $producto->nombre }}</td>
                                    <td class="text-center">{{ $producto->pivot->cantidad }}</td>
                                    <td class="text-end">L {{ number_format($producto->pivot->precio_unitario, 2) }}</td>
                                    <td class="text-end">L {{ number_format($producto->pivot->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end">Subtotal</td>
                                <td class="text-end">L {{ number_format($pedido->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Descuento</td>
                                <td class="text-end text-success">- L {{ number_format($pedido->descuento, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total</td>
                                <td class="text-end fw-bold">L {{ number_format($pedido->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>


            <div class="card border-0 shadow-sm">
                <div class="card-body pb-0">
                    <h2 class="h6 fw-bold mb-3">Pagos registrados</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Método</th>
                                <th>Referencia</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pedido->pagos as $pago)
                                <tr>
                                    <td>{{ $pago->fecha_pago }}</td>
                                    <td>{{ $pago->metodo_pago }}</td>
                                    <td>{{ $pago->referencia ?: '—' }}</td>
                                    <td class="text-end">L {{ number_format($pago->monto, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Este pedido aún no tiene pagos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

   
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Resumen</h2>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Estado</span>
                        <span class="badge {{ $badgeClass }}">{{ $pedido->estado }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total</span>
                        <span class="fw-semibold">L {{ number_format($pedido->total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Pagado</span>
                        <span>L {{ number_format($pedido->total_pagado, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Saldo pendiente</span>
                        <span class="fw-bold {{ $pedido->saldo_pendiente > 0 ? 'text-danger' : 'text-success' }}">
                            L {{ number_format($pedido->saldo_pendiente, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Cambiar estado</h2>
                    <form action="{{ route('pedidos.estado', $pedido->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="estado" class="form-select mb-3">
                            @foreach (\App\Models\Pedido::ESTADOS as $est)
                                <option value="{{ $est }}" @selected($pedido->estado === $est)>{{ $est }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary w-100"
                                onclick="return this.form.estado.value !== 'Cancelado' || confirm('¿Seguro que deseas cancelar este pedido?');">
                            Actualizar estado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
