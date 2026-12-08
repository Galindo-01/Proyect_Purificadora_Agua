<x-app-layout>
    <div class="container py-4" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold mb-0">Registrar Nuevo Pago</h2>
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
                <form method="POST" action="{{ route('pagos.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pedido con saldo pendiente *</label>
                        <select name="pedido_id" class="form-select" required>
                            <option value="">Seleccione un pedido...</option>
                            @foreach ($pedidos as $ped)
                                @php $saldo = round($ped->total - ($ped->total_pagado ?? 0), 2); @endphp
                                <option value="{{ $ped->id }}"
                                    {{ old('pedido_id', $pedido_id) == $ped->id ? 'selected' : '' }}>
                                    {{ $ped->numero_pedido }} - {{ $ped->cliente->nombre ?? 'Cliente' }} (Saldo: L
                                    {{ number_format($saldo, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fecha de pago *</label>
                            <input type="date" name="fecha_pago" class="form-control"
                                value="{{ old('fecha_pago', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Monto (L) *</label>
                            <input type="number" step="0.01" min="0.01" name="monto" class="form-control"
                                value="{{ old('monto') }}" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Método de pago *</label>
                            <select name="metodo_pago" class="form-select" required>
                                @foreach ($metodos as $metodo)
                                    <option value="{{ $metodo }}"
                                        {{ old('metodo_pago') == $metodo ? 'selected' : '' }}>{{ $metodo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Referencia / Comprobante</label>
                            <input type="text" name="referencia" class="form-control" maxlength="100"
                                value="{{ old('referencia') }}" placeholder="Opcional">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Observación</label>
                        <textarea name="observacion" class="form-control" rows="2" maxlength="500">{{ old('observacion') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
