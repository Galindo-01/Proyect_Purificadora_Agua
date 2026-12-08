<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h4 fw-bold text-dark mb-0">Registrar Nuevo Equipo</h1>
            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('equipos.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label for="codigo" class="form-label fw-semibold">Código *</label>
                                <input type="text" id="codigo" name="codigo"
                                       class="form-control @error('codigo') is-invalid @enderror"
                                       value="{{ old('codigo') }}" placeholder="Ej. EQ-001" required>
                                @error('codigo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-8">
                                <label for="nombre" class="form-label fw-semibold">Nombre del equipo *</label>
                                <input type="text" id="nombre" name="nombre"
                                       class="form-control @error('nombre') is-invalid @enderror"
                                       value="{{ old('nombre') }}" placeholder="Ej. Bomba centrífuga industrial" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="categoria" class="form-label fw-semibold">Categoría *</label>
                                <select id="categoria" name="categoria"
                                        class="form-select @error('categoria') is-invalid @enderror" required>
                                    <option value="">Selecciona una categoría...</option>
                                    @foreach (['Dispensador', 'Filtro', 'Bomba', 'Enfriador'] as $cat)
                                        <option value="{{ $cat }}" {{ old('categoria') === $cat ? 'selected' : '' }}>
                                            {{ $cat }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoria')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="estado" class="form-label fw-semibold">Estado *</label>
                                <select id="estado" name="estado"
                                        class="form-select @error('estado') is-invalid @enderror" required>
                                    @foreach (['Activo', 'En mantenimiento', 'Fuera de servicio'] as $est)
                                        <option value="{{ $est }}" {{ old('estado', 'Activo') === $est ? 'selected' : '' }}>
                                            {{ $est }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="cantidad_total" class="form-label fw-semibold">Cantidad total *</label>
                                <input type="number" id="cantidad_total" name="cantidad_total" min="1"
                                       class="form-control @error('cantidad_total') is-invalid @enderror"
                                       value="{{ old('cantidad_total', 1) }}" required>
                                @error('cantidad_total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="cantidad_disponible" class="form-label fw-semibold">Cantidad disponible *</label>
                                <input type="number" id="cantidad_disponible" name="cantidad_disponible" min="0"
                                       class="form-control @error('cantidad_disponible') is-invalid @enderror"
                                       value="{{ old('cantidad_disponible', 1) }}" required>
                                @error('cantidad_disponible')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="fecha_adquisicion" class="form-label fw-semibold">Fecha de adquisición</label>
                                <input type="date" id="fecha_adquisicion" name="fecha_adquisicion"
                                       class="form-control @error('fecha_adquisicion') is-invalid @enderror"
                                       value="{{ old('fecha_adquisicion') }}">
                                @error('fecha_adquisicion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label fw-semibold">Descripción / observaciones</label>
                                <textarea id="descripcion" name="descripcion" rows="3"
                                          class="form-control @error('descripcion') is-invalid @enderror"
                                          placeholder="Detalles técnicos, capacidad o ubicación del equipo">{{ old('descripcion') }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar equipo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>