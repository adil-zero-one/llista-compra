@extends('layouts.master')

@section('titulo', 'Inicio - Lista de la compra')

@section('content')

    <div class="container mt-4 mb-5">

        @auth
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-5">

                    <img src="{{ asset('img/minilogo.png') }}"
                        alt="Logo de Lista de la compra"
                        class="img-fluid mb-3"
                        style="max-width: 100px;">

                    <h2>Bienvenido, {{ Auth::user()->name }}</h2>

                    <p class="text-muted">
                        Organiza tus compras y consulta tus listas.
                    </p>

                    <div class="row justify-content-center g-3 mt-3">

                        <div class="col-md-5 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body py-4">

                                    <h5 class="card-title">Mis listas</h5>

                                    <p class="card-text">
                                        Consulta y gestiona tus listas de la compra.
                                    </p>

                                    <a href="{{ route('lista.index', ['tipo' => 'propias']) }}" class="btn btn-success">
                                        Ver mis listas
                                    </a>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-5 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body py-4">

                                    <h5 class="card-title">Listas compartidas</h5>

                                    <p class="card-text">
                                        Consulta las listas que otros usuarios han compartido contigo.
                                    </p>

                                    <a href="{{ route('lista.index', ['tipo' => 'compartidas']) }}" class="btn btn-success">
                                        Ver listas compartidas
                                    {{-- <a href="{{ route('lista.amigos') }}" class="btn btn-outline-success"> --}}
                                    <a href="" class="btn btn-outline-success">
                                        Ver listas de amigos
                                    </a>

                                </div>
                            </div>
                        </div>

                    </div>

                    <hr class="my-4">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-outline-danger">
                            Cerrar sesión
                        </button>
                    </form>

                </div>
            </div>
        @endauth

        @guest
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">

                    <img src="{{ asset('img/minilogo.png') }}"
                        alt="Logo de Lista de la compra"
                        class="img-fluid mb-3"
                        style="max-width: 100px;">

                    <h2>Bienvenido a Lista de la compra</h2>

                    <p class="text-muted">
                        Organiza tus productos y prepara tus compras fácilmente.
                    </p>

                    <p>
                        Inicia sesión o crea una cuenta para empezar a gestionar tus listas.
                    </p>

                    <div class="d-flex justify-content-center gap-2 mt-4">

                        <a href="{{ route('login') }}" class="btn btn-primary">
                            Iniciar sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-success">
                                Registrarse
                            </a>
                        @endif

                    </div>

                </div>
            </div>
        @endguest

    </div>

@endsection
