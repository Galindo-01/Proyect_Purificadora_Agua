 {{-- Para no olvidar esta sección es de contacto y formulario de solicitud de información  --}}
 <section id="cotizacion" class="py-5 bg-light border-top">
     <div class="container py-2">
         <div class="row g-4 align-items-start">
             <div class="col-lg-5">
                 <span class="badge text-bg-primary mb-2 px-3 py-2">Atención al Cliente</span>
                 <h2 class="h2 fw-bold text-dark mb-3">Información de contacto</h2>
                 <p class="text-secondary mb-4">
                     ¿Necesitas abastecimiento para tu hogar, comercio u oficina? Escríbenos o completa el
                     formulario para enviarte una cotización personalizada.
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
                         <h3 class="h4 fw-bold text-dark mb-2">Solicitar información o cotización</h3>
                         <p class="text-muted small mb-4">
                             Completa los datos y nuestro equipo comercial responderá tu solicitud.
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

                             <div class="row g-3">
                                 <div class="col-md-6">
                                     <label for="nombre" class="form-label fw-semibold">Nombre o
                                         empresa</label>
                                     <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                                         class="form-control @error('nombre') is-invalid @enderror"
                                         placeholder="Ej. Juan Pérez / Oficina Central" required>
                                     @error('nombre')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                 </div>

                                 <div class="col-md-6">
                                     <label for="tipo_cliente" class="form-label fw-semibold">Tipo de
                                         cliente</label>
                                     <select id="tipo_cliente" name="tipo_cliente"
                                         class="form-select @error('tipo_cliente') is-invalid @enderror" required>
                                         <option value="">Selecciona una opción...</option>
                                         <option value="Persona"
                                             {{ old('tipo_cliente') === 'Persona' ? 'selected' : '' }}>
                                             Persona / Hogar
                                         </option>
                                         <option value="Empresa"
                                             {{ old('tipo_cliente') === 'Empresa' ? 'selected' : '' }}>
                                             Empresa / Comercio
                                         </option>
                                     </select>
                                     @error('tipo_cliente')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                 </div>

                                 <div class="col-md-6">
                                     <label for="telefono" class="form-label fw-semibold">Teléfono</label>
                                     <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}"
                                         class="form-control @error('telefono') is-invalid @enderror"
                                         placeholder="Ej. 9999-9999" required>
                                     @error('telefono')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                 </div>

                                 <div class="col-md-6">
                                     <label for="correo" class="form-label fw-semibold">Correo
                                         electrónico</label>
                                     <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                                         class="form-control @error('correo') is-invalid @enderror"
                                         placeholder="correo@ejemplo.com" required>
                                     @error('correo')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                 </div>

                                 <div class="col-12">
                                     <label for="interes" class="form-label fw-semibold">Producto o paquete de
                                         interés</label>
                                     <select id="interes" name="interes"
                                         class="form-select @error('interes') is-invalid @enderror" required>
                                         <option value="">Selecciona una presentación o paquete...</option>

                                         @if ((isset($productos) && $productos->count() > 0) || (isset($paquetes) && $paquetes->count() > 0))
                                             @if (isset($productos) && $productos->count() > 0)
                                                 <optgroup label="Presentaciones de agua">
                                                     @foreach ($productos as $producto)
                                                         <option value="{{ $producto->nombre }}"
                                                             {{ old('interes') === $producto->nombre ? 'selected' : '' }}>
                                                             {{ $producto->nombre }} (L
                                                             {{ number_format($producto->precio_venta, 2) }})
                                                         </option>
                                                     @endforeach
                                                 </optgroup>
                                             @endif

                                             @if (isset($paquetes) && $paquetes->count() > 0)
                                                 <optgroup label="Paquetes comerciales">
                                                     @foreach ($paquetes as $paquete)
                                                         <option value="Paquete {{ $paquete->nombre }}"
                                                             {{ old('interes') === 'Paquete ' . $paquete->nombre ? 'selected' : '' }}>
                                                             Paquete {{ $paquete->nombre }} (L
                                                             {{ number_format($paquete->precio, 2) }})
                                                         </option>
                                                     @endforeach
                                                 </optgroup>
                                             @endif
                                         @else
                                             <option value="Garrafón de 5 galones"
                                                 {{ old('interes') === 'Garrafón de 5 galones' ? 'selected' : '' }}>
                                                 Garrafón de 5 galones</option>
                                             <option value="Botella de 1 galón"
                                                 {{ old('interes') === 'Botella de 1 galón' ? 'selected' : '' }}>
                                                 Botella de 1 galón</option>
                                             <option value="Botella de 1 litro"
                                                 {{ old('interes') === 'Botella de 1 litro' ? 'selected' : '' }}>
                                                 Botella de 1 litro</option>
                                             <option value="Botella de 500 ml"
                                                 {{ old('interes') === 'Botella de 500 ml' ? 'selected' : '' }}>Botella
                                                 de 500 ml</option>
                                             <option value="Paquete Hogar básico"
                                                 {{ old('interes') === 'Paquete Hogar básico' ? 'selected' : '' }}>
                                                 Paquete Hogar básico (2 garrafones)</option>
                                             <option value="Paquete Hogar familiar"
                                                 {{ old('interes') === 'Paquete Hogar familiar' ? 'selected' : '' }}>
                                                 Paquete Hogar familiar (4 garrafones)</option>
                                             <option value="Paquete Oficina pequeña"
                                                 {{ old('interes') === 'Paquete Oficina pequeña' ? 'selected' : '' }}>
                                                 Paquete Oficina pequeña (10 garrafones)</option>
                                             <option value="Paquete Oficina empresarial"
                                                 {{ old('interes') === 'Paquete Oficina empresarial' ? 'selected' : '' }}>
                                                 Paquete Oficina empresarial (20 garrafones)</option>
                                         @endif
                                     </select>
                                     @error('interes')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                 </div>

                                 <div class="col-12">
                                     <label for="mensaje" class="form-label fw-semibold">Detalle de la
                                         solicitud</label>
                                     <textarea id="mensaje" name="mensaje" rows="4" class="form-control @error('mensaje') is-invalid @enderror"
                                         placeholder="Indica cantidades aproximadas, dirección de entrega o frecuencia deseada..." required>{{ old('mensaje') }}</textarea>
                                     @error('mensaje')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                 </div>

                                 <div class="col-12 pt-2">
                                     <button type="submit" class="btn btn-outline-primary btn-lg w-100">
                                         Enviar solicitud de cotización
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
