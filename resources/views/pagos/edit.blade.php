<x-app-layout>
    <div class="container py-4" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold mb-0">Editar Pago</h2>
            <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary btn-sm">Volver a pagos</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="alert alert-light border mb-3">
                    <strong>Pedido:</strong> {{ $pago->pedido->numero_pedido ?? 'N/A' }} ({{ $pago->pedido->cliente->nombre ?? 'Cliente' }})<br>
                    <strong>Monto máximo permitido:</strong> L {{ number_format($disponible, 2) }}
                </div>

                <form method="POST" action="{{ route('pagos.update', $pago) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fecha de pago *</label>
                            <input type="date" name="fecha_pago" class="form-control" value="{{ old('fecha_pago', \Carbon\Carbon::parse($pago->fecha_pago)->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Monto (L) *</label>
                            <input type="number" step="0.01" min="0.01" name="monto" class="form-control" value="{{ old('monto', $pago->monto) }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Método de pago *</label>
                            <select name="metodo_pago" class="form-select" required>
                                @foreach ($metodos as $metodo)
                                    <option value="{{ $metodo }}" {{ old('metodo_pago', $pago->metodo_pago) == $metodo ? 'selected' : '' }}>{{ $metodo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Referencia</label>
                            <input type="text" name="referencia" class="form-control" maxlength="100" value="{{ old('referencia', $pago->referencia) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Observación</label>
                        <textarea name="observacion" class="form-control" rows="2" maxlength="500">{{ old('observacion', $pago->observacion) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>