<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Nuevo Paquete Comercial</h1>
                    <p class="text-secondary small mb-0">Configura el combo y selecciona los productos que incluye</p>
                </div>
                <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Volver</a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('paquetes.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="nombre" class="form-label fw-semibold">Nombre del paquete *</label>
                                <input type="text" id="nombre" name="nombre"
                                    class="form-control @error('nombre') is-invalid @enderror"
                                    value="{{ old('nombre') }}" placeholder="Ej. Hogar Familiar">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-3">
                                <label for="precio" class="form-label fw-semibold">Precio (L) *</label>
                                <input type="number" step="0.01" min="0" id="precio" name="precio"
                                    class="form-control @error('precio') is-invalid @enderror"
                                    value="{{ old('precio') }}" placeholder="0.00">
                                @error('precio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-3">
                                <label for="duracion" class="form-label fw-semibold">Frecuencia / Duración</label>
                                <select id="duracion" name="duracion"
                                    class="form-select @error('duracion') is-invalid @enderror">
                                    <option value="">Seleccionar...</option>
                                    <option value="Único" {{ old('duracion') === 'Único' ? 'selected' : '' }}>Único
                                    </option>
                                    <option value="Semanal" {{ old('duracion') === 'Semanal' ? 'selected' : '' }}>
                                        Semanal</option>
                                    <option value="Quincenal" {{ old('duracion') === 'Quincenal' ? 'selected' : '' }}>
                                        Quincenal</option>
                                    <option value="Mensual" {{ old('duracion') === 'Mensual' ? 'selected' : '' }}>
                                        Mensual</option>
                                </select>
                                @error('duracion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-8">
                                <label for="descripcion" class="form-label fw-semibold">Descripción comercial</label>
                                <textarea id="descripcion" name="descripcion" rows="2"
                                    class="form-control @error('descripcion') is-invalid @enderror"
                                    placeholder="Describe a quién va dirigido este paquete...">{{ old('descripcion') }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="estado" class="form-label fw-semibold">Estado en catálogo *</label>
                                <select id="estado" name="estado" class="form-select">
                                    <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo
                                        (visible al público)</option>
                                    <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo
                                        (oculto)</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h2 class="h6 fw-bold text-dark mb-1">Productos incluidos en el paquete</h2>
                        <p class="text-muted small mb-3">Marca los productos que forman parte del paquete e indica la
                            cantidad de cada uno.</p>

                        <div class="table-responsive border rounded">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;" class="text-center">Incluir</th>
                                        <th>Producto</th>
                                        <th>Presentación</th>
                                        <th>Precio unitario</th>
                                        <th style="width: 130px;">Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($productos as $producto)
                                        @php
                                            $seleccionado = old('productos.' . $producto->id . '.seleccionado') == '1';
                                            $cantidad = old('productos.' . $producto->id . '.cantidad', 1);
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" class="form-check-input"
                                                    name="productos[{{ $producto->id }}][seleccionado]" value="1"
                                                    {{ $seleccionado ? 'checked' : '' }}>
                                            </td>
                                            <td class="fw-semibold">{{ $producto->nombre }}</td>
                                            <td class="text-muted small">
                                                {{ $producto->capacidad_litros ? $producto->capacidad_litros . ' L' : $producto->categoria }}
                                            </td>
                                            <td class="small">L {{ number_format($producto->precio_venta, 2) }}</td>
                                            <td>
                                                <input type="number" min="1"
                                                    class="form-control form-control-sm"
                                                    name="productos[{{ $producto->id }}][cantidad]"
                                                    value="{{ $cantidad }}">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                No hay productos activos registrados todavía.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('paquetes.index') }}" class="btn btn-light border">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar paquete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
