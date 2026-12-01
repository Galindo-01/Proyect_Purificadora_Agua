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
                    AGUA DAGAL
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
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        {{-- aqui debo poner una imagen del logo y llamado a la acción principal --}}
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
                            <img src="{{ asset('image/dagal-purificada.png') }}"
                                alt="Agua purificada lista para consumo y distribución" class="img-fluid w-100">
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

        {{-- Esta otra sección es de presentaciones de agua disponibles --}}
        <section id="presentaciones" class="py-5 bg-light border-top border-bottom">
            <div class="container py-2">
                <div class="row justify-content-center text-center mb-4">
                    <div class="col-lg-8">
                        <h2 class="h2 fw-bold text-dark mb-2">Presentaciones de agua disponibles</h2>
                        <p class="text-secondary mb-0">
                            Contamos con formatos pensados para el consumo diario en casa, oficinas, eventos y puntos de
                            venta.
                        </p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <span class="badge text-bg-primary align-self-start mb-3">Hogares y oficinas</span>
                                <h3 class="h5 fw-bold text-dark mb-1">Garrafón de 5 galones</h3>
                                <p class="small text-muted mb-3">Capacidad aproximada: 18.93 L</p>
                                <p class="text-secondary small flex-grow-1 mb-3">
                                    Ideal para dispensadores, uso familiar continuo y áreas de trabajo con alta
                                    rotación.
                                </p>
                                <a href="#cotizacion" class="btn btn-outline-primary btn-sm w-100">
                                    Cotizar presentación
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <span class="badge text-bg-info text-dark align-self-start mb-3">Familiar</span>
                                <h3 class="h5 fw-bold text-dark mb-1">Botella de 1 galón</h3>
                                <p class="small text-muted mb-3">Capacidad aproximada: 3.79 L</p>
                                <p class="text-secondary small flex-grow-1 mb-3">
                                    Práctica para cocina, reuniones familiares o abastecimiento complementario en casa.
                                </p>
                                <a href="#cotizacion" class="btn btn-outline-primary btn-sm w-100">
                                    Cotizar presentación
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <span class="badge text-bg-primary align-self-start mb-3">Individual</span>
                                <h3 class="h5 fw-bold text-dark mb-1">Botella de 1 litro</h3>
                                <p class="small text-muted mb-3">Capacidad: 1.00 L</p>
                                <p class="text-secondary small flex-grow-1 mb-3">
                                    Cómoda para llevar al trabajo, jornadas extensas, comercios y atención al cliente.
                                </p>
                                <a href="#cotizacion" class="btn btn-outline-primary btn-sm w-100">
                                    Cotizar presentación
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <span class="badge text-bg-info text-dark align-self-start mb-3">Personal</span>
                                <h3 class="h5 fw-bold text-dark mb-1">Botella de 500 ml</h3>
                                <p class="small text-muted mb-3">Capacidad: 0.50 L</p>
                                <p class="text-secondary small flex-grow-1 mb-3">
                                    Perfecta para refrigeradores, entregas rápidas, eventos, gimnasios y consumo
                                    personal.
                                </p>
                                <a href="#cotizacion" class="btn btn-outline-primary btn-sm w-100">
                                    Cotizar presentación
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Esta es la sección de servicios de distribución para que no se me olvide --}}
        <section id="distribucion" class="py-5 bg-white">
            <div class="container py-2">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <span class="badge text-bg-primary mb-2 px-3 py-2">Logística y Entregas</span>
                        <h2 class="h2 fw-bold text-dark mb-3">Servicios de distribución</h2>
                        <p class="text-secondary mb-3">
                            Coordinamos la entrega de tus pedidos de agua purificada con rutas organizadas para
                            evitar faltantes tanto en viviendas como en empresas.
                        </p>
                        <a href="#cotizacion" class="btn btn-primary">
                            Consultar cobertura y horarios
                        </a>
                    </div>

                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card h-100 border shadow-sm">
                                    <div class="card-body p-4">
                                        <h3 class="h6 fw-bold text-primary mb-2">Entrega a domicilio</h3>
                                        <p class="text-muted small mb-0">
                                            Abastecimiento directo a hogares con atención ágil y trato cercano.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border shadow-sm">
                                    <div class="card-body p-4">
                                        <h3 class="h6 fw-bold text-primary mb-2">Abastecimiento empresarial</h3>
                                        <p class="text-muted small mb-0">
                                            Suministro constante para oficinas, clínicas, comercios y establecimientos.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border shadow-sm">
                                    <div class="card-body p-4">
                                        <h3 class="h6 fw-bold text-primary mb-2">Entregas programadas</h3>
                                        <p class="text-muted small mb-0">
                                            Reposición periódica según el consumo habitual o plan acordado.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border shadow-sm">
                                    <div class="card-body p-4">
                                        <h3 class="h6 fw-bold text-primary mb-2">Pedidos bajo demanda</h3>
                                        <p class="text-muted small mb-0">
                                            Solicitudes puntuales para eventos, reuniones o picos de consumo.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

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

                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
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

                    <div class="col-md-6 col-lg-4">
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

                    <div class="col-md-6 col-lg-4">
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

                    <div class="col-md-6">
                        <div class="card h-100 border shadow-sm paquete-card">
                            <div class="card-body d-flex flex-column p-4">
                                <h3 class="h5 fw-bold text-dark mb-2">Oficina empresarial</h3>
                                <p class="text-muted small mb-3">20 garrafones de 5 galones</p>
                                <p class="text-secondary small flex-grow-1 mb-4">
                                    Diseñado para empresas, instituciones o centros con alto consumo de agua purificada.
                                </p>
                                <a href="#cotizacion" class="btn btn-outline-primary w-100 paquete-btn">
                                    Solicitar paquete
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border shadow-sm paquete-card">
                            <div class="card-body d-flex flex-column p-4">
                                <h3 class="h5 fw-bold text-dark mb-2">Distribución mensual</h3>
                                <p class="text-muted small mb-3">Entregas periódicas según cantidad acordada</p>
                                <p class="text-secondary small flex-grow-1 mb-4">
                                    Plan recurrente adaptado a tu programación mensual para mantener siempre
                                    disponibilidad.
                                </p>
                                <a href="#cotizacion" class="btn btn-outline-primary w-100 paquete-btn">
                                    Solicitar paquete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Cerrar">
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
                                            <input type="text" id="nombre" name="nombre"
                                                value="{{ old('nombre') }}"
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
                                                class="form-select @error('tipo_cliente') is-invalid @enderror"
                                                required>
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
                                            <input type="tel" id="telefono" name="telefono"
                                                value="{{ old('telefono') }}"
                                                class="form-control @error('telefono') is-invalid @enderror"
                                                placeholder="Ej. 9999-9999" required>
                                            @error('telefono')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="correo" class="form-label fw-semibold">Correo
                                                electrónico</label>
                                            <input type="email" id="correo" name="correo"
                                                value="{{ old('correo') }}"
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
                                                <option value="">Selecciona una presentación o paquete...
                                                </option>
                                                <option value="Garrafón de 5 galones"
                                                    {{ old('interes') === 'Garrafón de 5 galones' ? 'selected' : '' }}>
                                                    Garrafón de 5 galones
                                                </option>
                                                <option value="Botella de 1 galón"
                                                    {{ old('interes') === 'Botella de 1 galón' ? 'selected' : '' }}>
                                                    Botella de 1 galón
                                                </option>
                                                <option value="Botella de 1 litro"
                                                    {{ old('interes') === 'Botella de 1 litro' ? 'selected' : '' }}>
                                                    Botella de 1 litro
                                                </option>
                                                <option value="Botella de 500 ml"
                                                    {{ old('interes') === 'Botella de 500 ml' ? 'selected' : '' }}>
                                                    Botella de 500 ml
                                                </option>
                                                <option value="Paquete Hogar básico"
                                                    {{ old('interes') === 'Paquete Hogar básico' ? 'selected' : '' }}>
                                                    Paquete Hogar básico (2 garrafones)
                                                </option>
                                                <option value="Paquete Hogar familiar"
                                                    {{ old('interes') === 'Paquete Hogar familiar' ? 'selected' : '' }}>
                                                    Paquete Hogar familiar (4 garrafones)
                                                </option>
                                                <option value="Paquete Oficina pequeña"
                                                    {{ old('interes') === 'Paquete Oficina pequeña' ? 'selected' : '' }}>
                                                    Paquete Oficina pequeña (10 garrafones)
                                                </option>
                                                <option value="Paquete Oficina empresarial"
                                                    {{ old('interes') === 'Paquete Oficina empresarial' ? 'selected' : '' }}>
                                                    Paquete Oficina empresarial (20 garrafones)
                                                </option>
                                                <option value="Distribución mensual"
                                                    {{ old('interes') === 'Distribución mensual' ? 'selected' : '' }}>
                                                    Distribución mensual personalizada
                                                </option>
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


    </main>

    {{-- esto es el pie de página  --}}
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary">
                <div class="col-lg-5">
                    <h2 class="h5 fw-bold text-white mb-2">Purificadora de Agua</h2>
                    <p class="text-secondary small mb-0">
                        Producción, purificación, envasado y distribución de agua purificada con estándares de higiene y
                        entrega puntual para hogares y empresas.
                    </p>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h3 class="h6 fw-bold text-white mb-3">Enlaces rápidos</h3>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><a href="#presentacion"
                                class="text-secondary text-decoration-none">Nosotros</a></li>
                        <li class="mb-2"><a href="#presentaciones"
                                class="text-secondary text-decoration-none">Presentaciones</a></li>
                        <li class="mb-2"><a href="#distribucion"
                                class="text-secondary text-decoration-none">Distribución</a></li>
                        <li class="mb-2"><a href="#paquetes"
                                class="text-secondary text-decoration-none">Paquetes</a></li>
                        <li><a href="#galeria" class="text-secondary text-decoration-none">Galería</a></li>
                    </ul>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <h3 class="h6 fw-bold text-white mb-3">Redes sociales y contacto</h3>
                    <p class="text-secondary small mb-3">
                        Síguenos para conocer promociones, horarios de ruta y novedades de nuestra planta.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-outline-light btn-sm"
                            aria-label="Facebook de la empresa">Facebook</a>
                        <a href="#" class="btn btn-outline-light btn-sm"
                            aria-label="Instagram de la empresa">Instagram</a>
                        <a href="#" class="btn btn-outline-light btn-sm"
                            aria-label="WhatsApp de ventas">WhatsApp</a>
                    </div>
                </div>
            </div>

            <div
                class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small text-secondary">
                <p class="mb-2 mb-sm-0">© {{ date('Y') }} Purificadora de Agua. Todos los derechos reservados a
                    DAMAS.</p>
                <p class="mb-0">Sistema de Gestión y Atención Comercial</p>
            </div>
        </div>
    </footer>
</body>

</html>
