<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#198754">
    {{-- @yield('titulo', '...') imprime el titulo que cada pagina define con @section('titulo', '...');
         el segundo valor es el que sale si una pagina no define ninguno --}}
    <title>@yield('titulo', 'Lista de la compra')</title>

    {{-- icono de la pestaña del navegador (public/favicon.svg) --}}
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    {{-- iconos de bootstrap: se usan asi  <i class="bi bi-person" aria-hidden="true"></i> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

{{-- d-flex flex-column min-vh-100 + flex-grow-1 en <main> = el footer siempre queda abajo del todo --}}
<body class="bg-body-tertiary d-flex flex-column min-vh-100">

    {{-- ACCESIBILIDAD: con el teclado (Tab) este enlace aparece el primero y salta el menu --}}
    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    @include('partials.navbar')

    {{-- <main> = la zona principal de la pagina (los lectores de pantalla pueden saltar directamente aqui) --}}
    <main id="contenido" class="container flex-grow-1 py-4" tabindex="-1">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="border-top bg-white py-3 mt-4">
        <div class="container small text-body-secondary d-flex flex-wrap justify-content-between gap-2">
            <span>© {{ date('Y') }} Lista de la compra</span>
            <span>Proyecto DevChallenge 2</span>
        </div>
    </footer>

    {{-- ventanas emergentes compartidas (solo con sesion iniciada) --}}
    @auth
        @include('partials.modal-nueva-lista')
        @include('partials.modal-confirmar')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // ---- ventana "¿Seguro?": cualquier boton con data-confirmar-* rellena el texto y la URL del formulario
                var confirmar = document.getElementById('modalConfirmar');
                if (confirmar) {
                    confirmar.addEventListener('show.bs.modal', function (evento) {
                        var boton = evento.relatedTarget; // el boton que ha abierto la ventana
                        if (!boton) return;
                        document.getElementById('modalConfirmarForm').action = boton.getAttribute('data-confirmar-action');
                        document.getElementById('modalConfirmarTitulo').textContent = boton.getAttribute('data-confirmar-titulo') || 'Confirmar';
                        document.getElementById('modalConfirmarMensaje').textContent = boton.getAttribute('data-confirmar-mensaje') || '';
                        document.getElementById('modalConfirmarBoton').textContent = boton.getAttribute('data-confirmar-boton') || 'Aceptar';
                    });
                }

                // ---- ventana "Nueva lista": pone el cursor en el campo y se reabre sola si el servidor devolvio un error
                var nueva = document.getElementById('modalNuevaLista');
                if (nueva) {
                    nueva.addEventListener('shown.bs.modal', function () {
                        nueva.querySelector('input[name="nombre"]').focus();
                    });
                    if (nueva.getAttribute('data-abrir') === '1') {
                        bootstrap.Modal.getOrCreateInstance(nueva).show();
                    }
                }
            });
        </script>
    @endauth
</body>

</html>
