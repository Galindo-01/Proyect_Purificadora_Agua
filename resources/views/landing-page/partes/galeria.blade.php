{{-- LA GALERIA --}}
<section id="galeria" class="py-5 bg-white border-top">
    <div class="container py-2">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <h2 class="h2 fw-bold text-dark mb-2">Nuestra Planta, Producción y Distribución</h2>
                <p class="text-secondary mb-0">
                    Conoce un poco mas sobre nuestras instalaciones, el proceso de purificación y envasado, y
                    nuestras unidades de
                    reparto.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border shadow-sm overflow-hidden">
                    <img src="{{ asset('image/galeria_planta.jpeg') }}" class="card-img-top img-fluid">
                    <div class="card-body p-4">
                        <span class="badge text-bg-primary mb-2">Planta</span>
                        <h3 class="h6 fw-bold text-dark mb-1">Área de purificación</h3>
                        <p class="text-muted small mb-0">
                            Sistemas de filtración y tanques de almacenamiento higienizados.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border shadow-sm overflow-hidden">
                    <img src="{{ asset('image/galeria_produccion.jpeg') }}" class="card-img-top img-fluid">
                    <div class="card-body p-4">
                        <span class="badge text-bg-info text-dark mb-2">Producción</span>
                        <h3 class="h6 fw-bold text-dark mb-1">Envasado y sellado</h3>
                        <p class="text-muted small mb-0">
                            Lavado profundo, llenado controlado y sellado hermético para garantizar pureza.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border shadow-sm overflow-hidden">
                    <img src="{{ asset('image/galeria_distribucion.jpeg') }}" class="card-img-top img-fluid">
                    <div class="card-body p-4">
                        <span class="badge text-bg-primary mb-2">Distribución</span>
                        <h3 class="h6 fw-bold text-dark mb-1">Rutas de entrega</h3>
                        <p class="text-muted small mb-0">
                            Unidades listas para abastecer hogares, comercios y oficinas con puntualidad.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
