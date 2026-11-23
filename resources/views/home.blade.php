@extends('layouts.master')

@section('titulo', 'Lista de la compra - Compra en equipo')

{{--
    portada para visitantes SIN sesion.
    si ya has iniciado sesion, la ruta "/" (routes/web.php) te manda directamente al panel.
--}}
@section('content')

    {{-- HERO  --}}
    <section class="row align-items-center g-5 py-4 py-lg-5" aria-labelledby="titulo-hero">

        <div class="col-lg-6">
            <img src="{{ asset('img/logo.svg') }}" alt="Lista de la compra" height="64" class="mb-4">

            <h1 class="display-5 fw-bold mb-3" id="titulo-hero">
                La lista de la compra que se hace <span class="text-success">entre todos</span>
            </h1>

            <p class="lead text-body-secondary mb-4">
                Crea tus listas, compártelas con tu familia o tus compañeros de piso y marca lo que ya
                está en el carro. Todos ven la misma lista, siempre al día.
            </p>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="{{ route('register') }}" class="btn btn-success btn-lg">Crear cuenta gratis</a>
                <a href="{{ route('login') }}" class="btn btn-outline-success btn-lg">Iniciar sesión</a>
            </div>

            <p class="small text-body-secondary mb-0">
                ¿Prefieres no recordar otra contraseña?
                <a href="{{ route('auth.google') }}" class="link-success fw-medium">Entra con Google</a>
            </p>
        </div>

        {{-- ilustracion decorativa: una lista de ejemplo. aria-hidden = los lectores de pantalla la ignoran --}}
        <div class="col-lg-6" aria-hidden="true">
            <div class="hero-ilustracion p-4 mx-auto" style="max-width: 420px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold fs-5">Compra semanal</span>
                    <span class="badge text-bg-success">Mía</span>
                </div>

                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 50%"></div>
                </div>

                <ul class="list-unstyled mb-3">
                    <li class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <i class="bi bi-check-circle-fill text-success fs-4"></i>
                        <span class="flex-grow-1 text-decoration-line-through text-body-secondary">Leche</span>
                        <span class="badge text-bg-light border">× 2</span>
                    </li>
                    <li class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <i class="bi bi-check-circle-fill text-success fs-4"></i>
                        <span class="flex-grow-1 text-decoration-line-through text-body-secondary">Pan</span>
                        <span class="badge text-bg-light border">× 1</span>
                    </li>
                    <li class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <i class="bi bi-circle text-secondary fs-4"></i>
                        <span class="flex-grow-1">Manzanas</span>
                        <span class="badge text-bg-light border">× 6</span>
                    </li>
                    <li class="d-flex align-items-center gap-3 py-2">
                        <i class="bi bi-circle text-secondary fs-4"></i>
                        <span class="flex-grow-1">Huevos</span>
                        <span class="badge text-bg-light border">× 12</span>
                    </li>
                </ul>

                <span class="badge text-bg-info"><i class="bi bi-people me-1"></i>Compartida con 2 personas</span>
            </div>
        </div>
    </section>

    {{-- ============================ QUE PUEDES HACER ============================ --}}
    <section class="py-4" aria-labelledby="titulo-funciones">
        <h2 class="h3 text-center mb-4" id="titulo-funciones">Todo lo que necesitas, sin complicaciones</h2>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-card-checklist fs-1 text-success" aria-hidden="true"></i>
                        <h3 class="h5 mt-2">Varias listas</h3>
                        <p class="text-body-secondary mb-0">
                            Una para la compra semanal, otra para la fiesta del sábado. Cada lista es personal
                            y tiene sus productos, organizados por categorías.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-people fs-1 text-success" aria-hidden="true"></i>
                        <h3 class="h5 mt-2">Compártelas</h3>
                        <p class="text-body-secondary mb-0">
                            Invita a quien quieras con su correo y elige si solo puede ver la lista o
                            también editarla.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-check2-circle fs-1 text-success" aria-hidden="true"></i>
                        <h3 class="h5 mt-2">Marca lo comprado</h3>
                        <p class="text-body-secondary mb-0">
                            Los productos completados se quedan en la lista, tachados, así sabes qué falta
                            y qué ya tienes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ COMO FUNCIONA ============================ --}}
    <section class="py-4" aria-labelledby="titulo-pasos">
        <h2 class="h3 text-center mb-4" id="titulo-pasos">Cómo funciona</h2>

        <ol class="list-unstyled row row-cols-1 row-cols-md-3 g-4 mb-0">
            <li class="col d-flex gap-3">
                <span class="paso-numero" aria-hidden="true">1</span>
                <div>
                    <h3 class="h6 mb-1">Crea tu cuenta</h3>
                    <p class="text-body-secondary mb-0">Con tu correo o con Google. Tarda menos de un minuto.</p>
                </div>
            </li>
            <li class="col d-flex gap-3">
                <span class="paso-numero" aria-hidden="true">2</span>
                <div>
                    <h3 class="h6 mb-1">Haz tu lista</h3>
                    <p class="text-body-secondary mb-0">Ponle nombre y añade productos del catálogo.</p>
                </div>
            </li>
            <li class="col d-flex gap-3">
                <span class="paso-numero" aria-hidden="true">3</span>
                <div>
                    <h3 class="h6 mb-1">Compártela y listo</h3>
                    <p class="text-body-secondary mb-0">Los demás la ven y la marcan mientras hacen la compra.</p>
                </div>
            </li>
        </ol>
    </section>

@endsection
