{{--
    barra de navegacion de TODA la web (la incluye layouts/master.blade.php).

    @auth ... @endauth  : solo se ve con sesion iniciada
    @guest ... @endguest  :  solo se ve SIN sesion
    request()->routeIs('x') : true si estamos en la ruta con ese nombre; lo usamos para
                               marcar el enlace activo (clase "active" de bootstrap)
--}}
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">

        {{-- el logo lleva al panel si hay sesion, y a la portada si no --}}
        <a class="navbar-brand fw-semibold text-success"
            href="{{ auth()->check() ? route('dashboard') : route('home') }}">
            <span style="font-size: 15pt">🛒</span>
            Lista de la compra
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Mostrar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            @auth
                {{-- ===== enlaces principales ===== --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                            href="{{ route('dashboard') }}">
                            Panel
                        </a>
                    </li>
                    <li class="nav-item">
                        {{-- routeIs acepta varios nombres a la vez, y admite comodines: 'lista.compartir*' --}}
                        {{-- el asterisco (*) actua como comodín para marcar activo el enlace en la ruta principal y cualquiera de sus subrutas: lista.compartidos.show etc --}}
                        <a class="nav-link {{ request()->routeIs('lista.index', 'lista.show', 'lista.edit', 'lista.compartir*', 'lista.compartidos*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('lista.index') }}">
                            Ver listas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('lista.create') ? 'active fw-semibold' : '' }}"
                            href="{{ route('lista.create') }}">
                            <span>&#10010;</span> Crear lista
                        </a>
                    </li>
                    <li class="nav-item">
                        {{-- en vez de escribir producto.index producto. .. usamos producto.* que inclye todas las subrutas de producto --}}
                        <a class="nav-link {{ request()->routeIs('producto.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('producto.index') }}">
                            Productos
                        </a>
                    </li>
                </ul>

                {{-- ===== menu de perfil (desplegable) ===== --}}
                <div class="dropdown ms-lg-3">
                    <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2 py-1 ps-1 pe-3"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @include('partials.avatar', ['user' => auth()->user(), 'size' => 32])
                        {{-- Str::before(texto, ' ') = lo que hay antes del primer espacio: solo el nombre de pila --}}
                        <span
                            class="small fw-medium">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="small text-muted">{{ auth()->user()->email }}</div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i>Mi perfil
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            {{-- logout tiene que ser un formulario POST con @csrf (no un enlace) --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

            @guest
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active fw-semibold' : '' }}"
                            href="{{ route('login') }}">Iniciar sesión</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-success btn-sm mt-1" href="{{ route('register') }}">Registrarse</a>
                    </li>
                </ul>
            @endguest

        </div>
    </div>
</nav>

{{-- rediseñando el navbar --}}