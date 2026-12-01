<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Purificadora de agua</title>
</head>

<body>
    <header class="sticky-top bg-white border-bottom shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light py-3" aria-label="Navegación principal">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                    Purificadora de Agua
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLanding"
                    aria-controls="navbarLanding" aria-expanded="false" aria-label="Alternar menú de navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarLanding">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mb-3 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="#presentacion">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#presentaciones">Presentaciones</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#distribucion">Distribución</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#paquetes">Paquetes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#galeria">Galería</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#cotizacion">Cotizar</a>
                        </li>
                    </ul>

                    <div class="d-flex gap-2 ms-lg-3">
                        <a href="#cotizacion" class="btn btn-primary btn-sm px-3">
                            Solicitar cotización
                        </a>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">
                                Panel admin
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        {{-- Sección Hero: imagen de agua purificada y llamado a la acción principal --}}
        <section id="inicio" class="py-5 bg-light border-bottom">
            <div class="container py-3">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="badge text-bg-primary mb-3 px-3 py-2">
                            Purificación y Distribución Confiable
                        </span>
                        <h1 class="display-5 fw-bold text-dark mb-3">
                            Agua purificada fresca y segura para tu hogar y negocio
                        </h1>
                        <p class="lead text-secondary mb-4">
                            Envasamos y distribuimos agua purificada bajo estrictos controles de calidad,
                            ofreciendo presentaciones prácticas y entregas puntuales para clientes residenciales
                            y empresariales.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#cotizacion" class="btn btn-primary btn-lg px-4">
                                Solicitar cotización
                            </a>
                            <a href="#presentaciones" class="btn btn-outline-primary btn-lg px-4">
                                Ver presentaciones
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm overflow-hidden">
                            <img
                                src="{{ asset('images/hero-agua-purificada.jpg') }}"
                                alt="Agua purificada lista para consumo y distribución"
                                class="img-fluid w-100"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <section id="presentacion" class="py-5 bg-white">
            <div class="container py-2">
                <div class="row justify-content-center text-center mb-4">
                    <div class="col-lg-8">
                        <h2 class="h2 fw-bold text-dark mb-3">Presentación de la empresa</h2>
                        <p class="text-secondary mb-0">
                            Somos una empresa dedicada a la producción, purificación, envasado y distribución
                            de agua purificada. Reemplazamos controles manuales dispersos por procesos
                            organizados para garantizar calidad constante en cada entrega.
                        </p>
                    </div>
                </div>

                <div class="row g-4 pt-2">
                    <div class="col-md-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="h5 fw-bold text-primary mb-2">Purificación certificada</h3>
                                <p class="text-muted mb-0">
                                    Procesos de filtración, desinfección y monitoreo continuo para asegurar
                                    agua cristalina, sin olores ni sabores indeseados.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="h5 fw-bold text-primary mb-2">Higiene en el envasado</h3>
                                <p class="text-muted mb-0">
                                    Manipulación cuidadosa de garrafones y botellas en áreas limpias y
                                    equipos revisados periódicamente.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="h5 fw-bold text-primary mb-2">Entrega oportuna</h3>
                                <p class="text-muted mb-0">
                                    Atención directa a hogares, comercios y oficinas con rutas de distribución
                                    planificadas y planes recurrentes.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
