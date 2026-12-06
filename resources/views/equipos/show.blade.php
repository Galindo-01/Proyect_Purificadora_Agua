<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h4 fw-bold text-dark mb-0">Detalle del Equipo</h1>
            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-primary fs-5">{{ $equipo->codigo }} — {{ $equipo->nombre }}</span>
                    @php
                        $badgeClass = match ($equipo->estado) {
                            'Activo' => 'text-bg-success',
                            'En mantenimiento' => 'text-bg-warning',
                            default => 'text-bg-danger',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $equipo->estado }}</span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Categoría</small>
                            <span class="fw-semibold">{{ $equipo->categoria }}</span>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted d-block">Fecha de adquisición</small>
                            <span class="fw-semibold">
                                {{ $equipo->fecha_adquisicion ? $equipo->fecha_adquisicion->format('d/m/Y') : 'No especificada' }}
                            </span>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted d-block">Cantidad total</small>
                            <span class="fw-semibold">{{ $equipo->cantidad_total }} unidades</span>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted d-block">Cantidad disponible</small>
                            <span class="fw-semibold">{{ $equipo->cantidad_disponible }} unidades</span>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block">Descripción</small>
                            <p class="mb-0">{{ $equipo->descripcion ?: 'Sin descripción registrada.' }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-primary">Editar equipo</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>