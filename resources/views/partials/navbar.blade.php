{{--
    barra de navegacion de TODA la web (la incluye layouts/master.blade.php).

    @auth ... @endauth     -> solo se ve con sesion iniciada
    @guest ... @endguest   -> solo se ve SIN sesion
    request()->routeIs('x') -> true si estamos en la ruta con ese nombre; marca el enlace activo
    aria-current="page"     -> le dice a los lectores de pantalla "estas en esta pagina"
--}}
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top" aria-label="Navegación principal">
    <div class="container">

        {{-- el logo lleva al panel si hay sesion, y a la portada si no.
             alt="" porque el texto "Lista de la compra" de al lado ya dice lo mismo --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-success-emphasis"
            href="{{ auth()->check() ? route('dashboard') : route('home') }}">
            <img src="{{ asset('img/logo-mark.svg') }}" alt="" width="34" height="34">
            <span>Lista de la compra</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Mostrar u ocultar el menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            @auth
                {{-- ===== enlaces principales ===== --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                            href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                            <i class="bi bi-house-door me-1" aria-hidden="true"></i>Panel
                        </a>
                    </li>
                    <li class="nav-item">
                        {{-- routeIs admite comodines: 'lista.*' = todas las rutas que empiezan por lista. --}}
                        <a class="nav-link {{ request()->routeIs('lista.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('lista.index') }}" @if (request()->routeIs('lista.*')) aria-current="page" @endif>
                            <i class="bi bi-card-checklist me-1" aria-hidden="true"></i>Mis listas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('producto.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('producto.index') }}" @if (request()->routeIs('producto.*')) aria-current="page" @endif>
                            <i class="bi bi-basket me-1" aria-hidden="true"></i>Productos
                        </a>
                    </li>
                </ul>

                {{-- ===== boton "Nueva lista": abre la ventana (partials/modal-nueva-lista) en cualquier pagina ===== --}}
                <button type="button" class="btn btn-success me-lg-3 mb-2 mb-lg-0" data-bs-toggle="modal"
                    data-bs-target="#modalNuevaLista">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva lista
                </button>

                {{-- ===== menu de perfil (desplegable) ===== --}}
                <div class="dropdown">
                    <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2 py-1 ps-1 pe-3"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="Menú de {{ auth()->user()->name }}">
                        @include('partials.avatar', ['user' => auth()->user(), 'size' => 32])
                        {{-- Str::before(texto, ' ') = lo que hay antes del primer espacio: solo el nombre de pila --}}
                        <span class="small fw-medium">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="small text-body-secondary">{{ auth()->user()->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2" aria-hidden="true"></i>Mi perfil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            {{-- logout tiene que ser un formulario POST con @csrf (no un enlace) --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

            @guest
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active fw-semibold' : '' }}"
                            href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>
                            Iniciar sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-success" href="{{ route('register') }}">Crear cuenta</a>
                    </li>
                </ul>
            @endguest

        </div>
    </div>
</nav>
