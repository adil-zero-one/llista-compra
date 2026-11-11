@extends('layouts.master')

@section('titulo', 'Inicio - Lista de la compra')

{{--
    portada para visitantes SIN sesion.
    si ya has iniciado sesion, la ruta "/" (routes/web.php) te manda directamente al panel,
    asi que aqui ya no hace falta el bloque @auth.
--}}
@section('content')

    <div class="mt-5 mb-5">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">

                <img src="{{ asset('img/minilogo.png') }}"
                     alt="Logo de Lista de la compra"
                     class="img-fluid mb-3"
                     style="max-width: 100px;">

                <h1 class="h2">Bienvenido a Lista de la compra</h1>

                <p class="text-muted mb-1">
                    Organiza tus productos y prepara tus compras fácilmente.
                </p>
                <p>
                    Inicia sesión o crea una cuenta para empezar a gestionar tus listas.
                </p>

                <div class="d-flex justify-content-center gap-2 mt-4">
                    <a href="{{ route('login') }}" class="btn btn-success">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-success">Registrarse</a>
                </div>

            </div>
        </div>
    </div>

@endsection
