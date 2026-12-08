<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold"
            href="{{ Route::has('dashboard') ? route('dashboard') : route('equipos.index') }}">
            AGUA DAGAL
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSistema"
            aria-controls="navbarSistema" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSistema">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if (Route::has('dashboard'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                            href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('equipos.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('equipos.index') }}">
                        Equipos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('paquetes.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('paquetes.index') }}">
                        Paquetes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('clientes.index') }}">
                        Clientes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('productos.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('productos.index') }}">
                        Productos
                    </a>
                </li>
                @if (Route::has('pedidos.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pedidos.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('pedidos.index') }}">
                            Pedidos
                        </a>
                    </li>
                @endif

                @if (Route::has('pagos.index') && Auth::user()->email !== 'empleado@dagal.com')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pagos.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('pagos.index') }}">
                            Pagos
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('landing.index') }}">
                        Sitio público
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white fw-semibold" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                Mi perfil
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
