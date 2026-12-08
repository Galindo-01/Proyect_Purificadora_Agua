{{-- Sección de contacto y formulario para realizar pedidos --}}
<section id="cotizacion" class="py-5 bg-light border-top">
    <div class="container py-2">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <span class="badge text-bg-primary mb-2 px-3 py-2">Atención al Cliente</span>
                <h2 class="h2 fw-bold text-dark mb-3">Información de contacto</h2>
                <p class="text-secondary mb-4">
                    ¿Necesitas abastecimiento para tu hogar, comercio u oficina? Completa el formulario para registrar
                    tu pedido directamente con nuestro equipo.
                </p>

                <div class="card border shadow-sm">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <h3 class="h6 fw-bold text-dark mb-1">Dirección de planta</h3>
                            <p class="text-muted small mb-0">Colonia Centro, Zona Industrial, La Ceiba,
                                Atlántida</p>
                        </div>
                        <div class="mb-3">
                            <h3 class="h6 fw-bold text-dark mb-1">Teléfono y WhatsApp</h3>
                            <p class="text-muted small mb-0">+504 2423-9090 / +504 9631-1120</p>
                        </div>
                        <div class="mb-3">
                            <h3 class="h6 fw-bold text-dark mb-1">Correo electrónico</h3>
                            <p class="text-muted small mb-0">ventas@dagal.com</p>
                        </div>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1">Horario de atención</h3>
                            <p class="text-muted small mb-0">Lunes a Sábado: 8:00 a. m. – 4:00 p. m.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="h4 fw-bold text-dark mb-1">Realizar pedido</h3>
                        <p class="text-muted small mb-4">
                            Llena tus datos básicos y elige un paquete o productos para agendar tu entrega.
                        </p>

                        @if (session('cotizacion_enviada'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('cotizacion_enviada') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar">
                                </button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show position-relative"
                                role="alert">
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                                    data-bs-dismiss="alert" aria-label="Cerrar">
                                </button>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('landing.cotizacion') }}" method="POST" novalidate>
                            @csrf

                            {{-- 1. DATOS DEL CLIENTE --}}
                            <h4 class="h6 fw-bold text-primary text-uppercase mb-3">1. Tus datos</h4>
                            <div class="row g-3 mb-4">
                                <div class="col-md-7">
                                    <label for="nombre" class="form-label fw-semibold">Nombre completo <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                                        class="form-control @error('nombre') is-invalid @enderror"
                                        placeholder="Ej. Juan Pérez" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-5">
                                    <label for="tipo_cliente" class="form-label fw-semibold">Tipo de cliente <span
                                            class="text-danger">*</span></label>
                                    <select id="tipo_cliente" name="tipo_cliente"
                                        class="form-select @error('tipo_cliente') is-invalid @enderror" required>
                                        <option value="">Selecciona...</option>
                                        <option value="Persona"
                                            {{ old('tipo_cliente') === 'Persona' ? 'selected' : '' }}>
                                            Persona
                                        </option>
                                        <option value="Empresa"
                                            {{ old('tipo_cliente') === 'Empresa' ? 'selected' : '' }}>
                                            Empresa
                                        </option>
                                    </select>
                                    @error('tipo_cliente')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-5">
                                    <label for="telefono" class="form-label fw-semibold">Teléfono <span
                                            class="text-danger">*</span></label>
                                    <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}"
                                        class="form-control @error('telefono') is-invalid @enderror"
                                        placeholder="Ej. 9999-9999" required>
                                    @error('telefono')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-7">
                                    <label for="correo_electronico" class="form-label fw-semibold">Correo electrónico
                                        <span class="text-danger">*</span></label>
                                    <input type="email" id="correo_electronico" name="correo_electronico"
                                        value="{{ old('correo_electronico') }}"
                                        class="form-control @error('correo_electronico') is-invalid @enderror"
                                        placeholder="correo@ejemplo.com" required>
                                    @error('correo_electronico')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="direccion" class="form-label fw-semibold">Dirección principal <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="direccion" name="direccion"
                                        value="{{ old('direccion') }}"
                                        class="form-control @error('direccion') is-invalid @enderror"
                                        placeholder="Colonia, calle, bloque y número de casa o local" required>
                                    @error('direccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- 2. QUÉ DESEAS PEDIR --}}
                            <h4 class="h6 fw-bold text-primary text-uppercase mb-3">2. ¿Qué deseas pedir?</h4>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="paquete_id" class="form-label fw-semibold">Paquete comercial</label>
                                    <select id="paquete_id" name="paquete_id"
                                        class="form-select @error('paquete_id') is-invalid @enderror">
                                        <option value="">Ningún paquete (elegir productos sueltos)</option>
                                        @if (isset($paquetes) && $paquetes->count() > 0)
                                            @foreach ($paquetes as $paquete)
                                                <option value="{{ $paquete->id }}"
                                                    {{ (string) old('paquete_id') === (string) $paquete->id ? 'selected' : '' }}>
                                                    {{ $paquete->nombre }} — L
                                                    {{ number_format($paquete->precio, 2) }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('paquete_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Desplegable para productos sueltos --}}
                                <div class="col-12">
                                    <button
                                        class="btn btn-outline-secondary btn-sm w-100 text-start d-flex justify-content-between align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapseProductos"
                                        aria-expanded="false" aria-controls="collapseProductos">
                                        <span>+ Agregar productos sueltos por unidad</span>
                                        <span class="badge text-bg-light border">Opcional</span>
                                    </button>

                                    <div class="collapse @if ($errors->has('pedido')) show @endif mt-2"
                                        id="collapseProductos">
                                        @if (isset($productos) && $productos->count() > 0)
                                            <div class="table-responsive border rounded"
                                                style="max-height: 220px; overflow-y: auto;">
                                                <table class="table table-sm align-middle mb-0">
                                                    <thead class="table-light sticky-top">
                                                        <tr>
                                                            <th class="ps-3">Producto</th>
                                                            <th class="text-end">Precio</th>
                                                            <th class="text-center pe-3" style="width: 110px;">Cant.
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($productos as $producto)
                                                            <tr>
                                                                <td class="ps-3 small fw-medium text-dark">
                                                                    {{ $producto->nombre }}
                                                                </td>
                                                                <td class="text-end text-muted small">
                                                                    L {{ number_format($producto->precio_venta, 2) }}
                                                                </td>
                                                                <td class="pe-3">
                                                                    <input type="number"
                                                                        name="productos[{{ $producto->id }}]"
                                                                        value="{{ old('productos.' . $producto->id, 0) }}"
                                                                        min="0" max="500"
                                                                        class="form-control form-control-sm text-center"
                                                                        aria-label="Cantidad de {{ $producto->nombre }}">
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <p class="text-muted small border rounded p-3 mb-0">
                                                No hay productos activos disponibles en este momento.
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="direccion_entrega" class="form-label fw-semibold">Dirección de entrega
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="direccion_entrega" name="direccion_entrega"
                                        value="{{ old('direccion_entrega') }}"
                                        class="form-control @error('direccion_entrega') is-invalid @enderror"
                                        placeholder="Dirección exacta y referencias donde entregaremos el pedido"
                                        required>
                                    @error('direccion_entrega')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Desplegable para campos opcionales --}}
                                <div class="col-12">
                                    <button
                                        class="btn btn-outline-secondary btn-sm w-100 text-start d-flex justify-content-between align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapseOpcionales"
                                        aria-expanded="false" aria-controls="collapseOpcionales">
                                        <span>+ Datos adicionales (Empresa, RTN, fecha u observaciones)</span>
                                        <span class="badge text-bg-light border">Opcional</span>
                                    </button>

                                    <div class="collapse @if (
                                        $errors->has('nombre_empresa') ||
                                            $errors->has('identidad') ||
                                            $errors->has('fecha_entrega') ||
                                            $errors->has('observaciones')) show @endif mt-2"
                                        id="collapseOpcionales">
                                        <div class="p-3 bg-light border rounded">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="nombre_empresa"
                                                        class="form-label fw-semibold small">Nombre de la empresa <span
                                                            class="text-muted fw-normal">(Si es Empresa)</span></label>
                                                    <input type="text" id="nombre_empresa" name="nombre_empresa"
                                                        value="{{ old('nombre_empresa') }}"
                                                        class="form-control form-control-sm @error('nombre_empresa') is-invalid @enderror"
                                                        placeholder="Ej. Inversiones Atlántida S.A.">
                                                    @error('nombre_empresa')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="identidad"
                                                        class="form-label fw-semibold small">Identidad / RTN</label>
                                                    <input type="text" id="identidad" name="identidad"
                                                        value="{{ old('identidad') }}"
                                                        class="form-control form-control-sm @error('identidad') is-invalid @enderror"
                                                        placeholder="Ej. 0101-1995-01234">
                                                    @error('identidad')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-5">
                                                    <label for="fecha_entrega"
                                                        class="form-label fw-semibold small">Fecha deseada</label>
                                                    <input type="date" id="fecha_entrega" name="fecha_entrega"
                                                        value="{{ old('fecha_entrega') }}" min="{{ date('Y-m-d') }}"
                                                        class="form-control form-control-sm @error('fecha_entrega') is-invalid @enderror">
                                                    @error('fecha_entrega')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-7">
                                                    <label for="observaciones"
                                                        class="form-label fw-semibold small">Observaciones</label>
                                                    <input type="text" id="observaciones" name="observaciones"
                                                        value="{{ old('observaciones') }}"
                                                        class="form-control form-control-sm @error('observaciones') is-invalid @enderror"
                                                        placeholder="Ej. Entregar por la tarde, portón azul">
                                                    @error('observaciones')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        Realizar pedido
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
