<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Detalle del Paquete</h1>
                    <p class="text-secondary small mb-0">Información comercial y desglose de productos</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('paquetes.edit', $paquete) }}" class="btn btn-primary">Editar</a>
                    <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Volver</a>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h4 fw-bold text-dark mb-1">{{ $paquete->nombre }}</h2>
                            <span class="text-muted small">Frecuencia:
                                {{ $paquete->duracion ?: 'No especificada' }}</span>
                        </div>
                        @if ($paquete->estado)
                            <span class="badge text-bg-success fs-6">Activo</span>
                        @else
                            <span class="badge text-bg-secondary fs-6">Inactivo</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Precio del paquete</span>
                        <span class="h3 fw-bold text-primary">L {{ number_format($paquete->precio, 2) }}</span>
                    </div>

                    <div>
                        <span class="text-muted small d-block">Descripción</span>
                        <p class="text-dark mb-0">{{ $paquete->descripcion ?: 'Sin descripción registrada.' }}</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h3 class="h6 fw-bold mb-0">Productos incluidos ({{ $paquete->productos->count() }})</h3>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Capacidad</th>
                                <th class="text-center">Cantidad incluida</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($paquete->productos as $producto)
                                <tr>
                                    <td class="fw-semibold">{{ $producto->nombre }}</td>
                                    <td>{{ $producto->categoria }}</td>
                                    <td>{{ $producto->capacidad_litros ? $producto->capacidad_litros . ' L' : 'N/A' }}
                                    </td>
                                    <td class="text-center fw-bold">{{ $producto->pivot->cantidad }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        Este paquete aún no tiene productos vinculados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
