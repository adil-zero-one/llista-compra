
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}" style="color: #777">
            <span style="font-size: 15pt">🛒</span>
            Lista de compra
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Mostrar navegación"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('llista-compra/lista/create') ? 'active' : '' }}"
                        href="{{ route('lista.create') }}">
                        <span>&#10010;</span>
                        Crear lista
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('llista-compra/lista/index') ? 'active' : '' }}"
                        href="{{ route('lista.index') }}">
                        <span></span>
                        Ver listas
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('llista-compra/producto/index') ? 'active' : '' }}"
                        href="{{ route('producto.index') }}">
                        Productos
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

{{-- rediseñando el navbar --}}