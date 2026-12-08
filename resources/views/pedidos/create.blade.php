<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">Nuevo pedido</h1>
                <small class="text-muted">Elige un paquete, productos sueltos o ambos. Los precios se toman del sistema.</small>
            </div>
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">
                Volver a pedidos
            </a>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pedidos.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                {{-- Cliente y entrega --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h6 fw-bold mb-3">Cliente y entrega</h2>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="cliente_id" class="form-label small fw-semibold">Cliente</label>
                                <select id="cliente_id" name="cliente_id" class="form-select">
                                    <option value="">Seleccione un cliente</option>
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}" data-direccion="{{ $cliente->direccion }}"
                                                @selected(old('cliente_id') == $cliente->id)>
                                            {{ $cliente->nombre }}{{ $cliente->nombre_empresa ? ' — ' . $cliente->nombre_empresa : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="direccion_entrega" class="form-label small fw-semibold">Dirección de entrega</label>
                                <input type="text" id="direccion_entrega" name="direccion_entrega" class="form-control"
                                       value="{{ old('direccion_entrega') }}">
                                <small class="text-muted">Se llena con la dirección del cliente; puedes cambiarla.</small>
                            </div>

                            <div class="col-md-6">
                                <label for="fecha_pedido" class="form-label small fw-semibold">Fecha del pedido</label>
                                <input type="date" id="fecha_pedido" name="fecha_pedido" class="form-control"
                                       value="{{ old('fecha_pedido', now()->toDateString()) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="fecha_entrega" class="form-label small fw-semibold">Fecha de entrega</label>
                                <input type="date" id="fecha_entrega" name="fecha_entrega" class="form-control"
                                       value="{{ old('fecha_entrega') }}">
                            </div>

                            <div class="col-12">
                                <label for="observaciones" class="form-label small fw-semibold">Observaciones</label>
                                <textarea id="observaciones" name="observaciones" class="form-control" rows="2">{{ old('observaciones') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Productos sueltos --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h6 fw-bold mb-0">Productos sueltos</h2>
                            <button type="button" id="agregarProducto" class="btn btn-sm btn-outline-primary">
                                + Agregar producto
                            </button>
                        </div>

                        <div id="filasProductos">
                            {{-- Si la validación falla, se vuelven a pintar las filas que ya había --}}
                            @foreach (old('productos', []) as $i => $fila)
                                <div class="row g-2 align-items-end mb-2 fila-producto">
                                    <div class="col-7">
                                        <select name="productos[{{ $i }}][producto_id]" class="form-select">
                                            <option value="">Seleccione un producto</option>
                                            @foreach ($productos as $producto)
                                                <option value="{{ $producto->id }}" @selected(($fila['producto_id'] ?? '') == $producto->id)>
                                                    {{ $producto->nombre }} — L {{ number_format($producto->precio_venta, 2) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <input type="number" min="1" name="productos[{{ $i }}][cantidad]" class="form-control"
                                               value="{{ $fila['cantidad'] ?? 1 }}">
                                    </div>
                                    <div class="col-2">
                                        <button type="button" class="btn btn-outline-danger w-100 quitar-producto">Quitar</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <p id="sinProductos" class="text-muted small mb-0">
                            No has agregado productos sueltos.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Columna derecha --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h6 fw-bold mb-3">Paquete</h2>
                        <select name="paquete_id" class="form-select">
                            <option value="">Sin paquete</option>
                            @foreach ($paquetes as $paquete)
                                <option value="{{ $paquete->id }}" @selected(old('paquete_id') == $paquete->id)>
                                    {{ $paquete->nombre }} — L {{ number_format($paquete->precio, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h6 fw-bold mb-3">Descuento adicional</h2>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number" step="0.01" min="0" name="descuento" class="form-control"
                                   value="{{ old('descuento', 0) }}">
                        </div>
                        <small class="text-muted">El descuento del paquete se calcula solo.</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Registrar pedido</button>
            </div>
        </div>
    </form>

    {{-- Molde de una fila: no se envía, JavaScript lo copia --}}
    <template id="moldeFila">
        <div class="row g-2 align-items-end mb-2 fila-producto">
            <div class="col-7">
                <select name="productos[__i__][producto_id]" class="form-select">
                    <option value="">Seleccione un producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">
                            {{ $producto->nombre }} — L {{ number_format($producto->precio_venta, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-3">
                <input type="number" min="1" name="productos[__i__][cantidad]" class="form-control" value="1">
            </div>
            <div class="col-2">
                <button type="button" class="btn btn-outline-danger w-100 quitar-producto">Quitar</button>
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const contenedor = document.getElementById('filasProductos');
            const molde = document.getElementById('moldeFila');
            const aviso = document.getElementById('sinProductos');
            let indice = {{ count(old('productos', [])) }} + 1000;

            function actualizarAviso() {
                aviso.style.display = contenedor.children.length ? 'none' : 'block';
            }

            // Agregar una fila nueva copiando el molde
            document.getElementById('agregarProducto').addEventListener('click', function () {
                const html = molde.innerHTML.replaceAll('__i__', indice++);
                contenedor.insertAdjacentHTML('beforeend', html);
                actualizarAviso();
            });

            // Quitar una fila
            contenedor.addEventListener('click', function (e) {
                if (e.target.classList.contains('quitar-producto')) {
                    e.target.closest('.fila-producto').remove();
                    actualizarAviso();
                }
            });

            // Llenar la dirección de entrega con la del cliente
            const cliente = document.getElementById('cliente_id');
            const direccion = document.getElementById('direccion_entrega');
            cliente.addEventListener('change', function () {
                const elegido = cliente.options[cliente.selectedIndex];
                if (elegido.dataset.direccion) {
                    direccion.value = elegido.dataset.direccion;
                }
            });

            actualizarAviso();
        });
    </script>
</x-app-layout>
