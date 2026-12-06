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
                        {{-- REEMPLAZA DESDE AQUÍ --}}
                        @auth
                            <li class="nav-item ms-lg-2 d-flex align-items-center gap-2">
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm px-3">
                                    Ir al Panel ({{ Auth::user()->name }})
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                                        Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item ms-lg-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">
                                    Iniciar sesión
                                </a>
                            </li>
                        @endauth
                        {{-- HASTA AQUÍ --}}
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

        @include('landing-page.partes.inicio')

        @include('landing-page.partes.presentacion')

        @include('landing-page.partes.servicios_distribucion')

        @include('landing-page.partes.paquetes')

        @include('landing-page.partes.galeria')

        @include('landing-page.partes.formulario_cotizacion')


    </main>

    @include('landing-page.partes.footer')


</body>

</html>
