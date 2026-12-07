{{-- Sección de presentaciones de agua disponibles --}}
<section id="presentaciones" class="py-5 bg-light border-top">
    <div class="container py-2">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <span class="badge text-bg-primary mb-2 px-3 py-2">Catálogo de Productos</span>
                <h2 class="h2 fw-bold text-dark mb-2">Presentaciones de agua disponibles</h2>
                <p class="text-secondary mb-0">
                    Agua purificada en diferentes capacidades para consumo personal, familiar o empresarial.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @if (isset($productos) && $productos->count() > 0)
                @foreach ($productos as $producto)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <span class="badge text-bg-light border text-primary">
                                        {{ $producto->categoria ?: 'Agua Purificada' }}
                                    </span>
                                    @if ($producto->capacidad_litros)
                                        <span class="text-muted small fw-semibold">
                                            {{ $producto->capacidad_litros }} L
                                        </span>
                                    @endif
                                </div>

                                <h3 class="h5 fw-bold text-dark mb-2">{{ $producto->nombre }}</h3>

                                <div class="h4 fw-bold text-primary mb-2">
                                    L {{ number_format($producto->precio_venta, 2) }}
                                </div>

                                <p class="text-secondary small flex-grow-1 mb-4">
                                    {{ $producto->descripcion ?: 'Presentación purificada y sellada bajo estrictos controles de higiene.' }}
                                </p>

                                <a href="#cotizacion" class="btn btn-outline-primary w-100">
                                    Solicitar presentación
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge text-bg-light border text-primary align-self-start mb-2">Botellón</span>
                            <h3 class="h5 fw-bold text-dark mb-2">Garrafón de 5 galones</h3>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Presentación ideal para hogares, oficinas y dispensadores.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100">Solicitar presentación</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge text-bg-light border text-primary align-self-start mb-2">Familiar</span>
                            <h3 class="h5 fw-bold text-dark mb-2">Botella de 1 galón</h3>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Presentación práctica y fácil de refrigerar para uso familiar diario.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100">Solicitar presentación</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <span
                                class="badge text-bg-light border text-primary align-self-start mb-2">Individual</span>
                            <h3 class="h5 fw-bold text-dark mb-2">Botella de 1 litro</h3>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Presentación individual cómoda para llevar al trabajo o estudio.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100">Solicitar presentación</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge text-bg-light border text-primary align-self-start mb-2">Personal</span>
                            <h3 class="h5 fw-bold text-dark mb-2">Botella de 500 ml</h3>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Presentación personal ligera para eventos, reuniones y consumo rápido.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100">Solicitar presentación</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
