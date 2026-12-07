{{-- Esta es la Sección de paquetes comerciales --}}
<section id="paquetes" class="py-5 bg-light border-top">
    <div class="container py-2">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <h2 class="h2 fw-bold text-dark mb-2">Paquetes comerciales</h2>
                <p class="text-secondary mb-0">
                    Opciones diseñadas según el volumen de consumo de cada hogar, oficina o negocio.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @if (isset($paquetes) && $paquetes->count() > 0)
                @foreach ($paquetes as $paquete)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 border shadow-sm paquete-card">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h3 class="h5 fw-bold text-dark mb-0">{{ $paquete->nombre }}</h3>
                                    @if ($paquete->duracion)
                                        <span class="badge text-bg-primary">{{ $paquete->duracion }}</span>
                                    @endif
                                </div>

                                <div class="h4 fw-bold text-primary mb-2">
                                    L {{ number_format($paquete->precio, 2) }}
                                </div>

                                @if ($paquete->productos->count() > 0)
                                    <p class="text-muted small mb-2">
                                        Incluye:
                                        @foreach ($paquete->productos as $producto)
                                            {{ $producto->pivot->cantidad }} {{ $producto->nombre }}@if (!$loop->last), @endif
                                        @endforeach
                                    </p>
                                @endif

                                <p class="text-secondary small flex-grow-1 mb-4">
                                    {{ $paquete->descripcion ?: 'Plan adaptado a tus necesidades de consumo de agua purificada.' }}
                                </p>

                                <a href="#cotizacion" class="btn btn-outline-primary w-100 paquete-btn">
                                    Solicitar paquete
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border shadow-sm paquete-card">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 fw-bold text-dark mb-2">Hogar básico</h3>
                            <p class="text-muted small mb-3">2 garrafones de 5 galones</p>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Pensado para parejas o familias pequeñas que buscan reposición sencilla y constante.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100 paquete-btn">
                                Solicitar paquete
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border shadow-sm paquete-card">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 fw-bold text-dark mb-2">Hogar familiar</h3>
                            <p class="text-muted small mb-3">4 garrafones de 5 galones</p>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Ideal para hogares con mayor consumo diario y necesidad de respaldo en casa.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100 paquete-btn">
                                Solicitar paquete
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border shadow-sm paquete-card">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 fw-bold text-dark mb-2">Oficina pequeña</h3>
                            <p class="text-muted small mb-3">10 garrafones de 5 galones</p>
                            <p class="text-secondary small flex-grow-1 mb-4">
                                Adecuado para equipos de trabajo, locales comerciales y áreas de recepción.
                            </p>
                            <a href="#cotizacion" class="btn btn-outline-primary w-100 paquete-btn">
                                Solicitar paquete
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>