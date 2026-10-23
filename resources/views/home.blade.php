@extends('layouts.master')

@section('titulo', 'Inicio - Lista de la compra')

@section('content')

    <div class="mt-4 mb-5">

        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                        Inicia sesión
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            regístrate
                        </a>
                    @endif
                @endauth
            </nav>
        @endif

        @auth
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-5">

                    <img src="{{ asset('img/minilogo.png') }}" alt="Logo de Lista de la compra" class="img-fluid mb-3"
                        style="max-width: 100px;">

                    <h2>
                        Bienvenido a tu lista de la compras
                    </h2>

                    <p class="text-muted">
                        Organiza tus compras y consulta tus listas.
                    </p>

                    <div class="row justify-content-center g-3 mt-3">

                        <div class="col-md-5 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body py-4">
                                    <h5 class="card-title">
                                        Mis listas
                                    </h5>

                                    <p class="card-text">
                                        Consulta y gestiona tus listas de la compra.
                                    </p>

                                    <a href="{{ route('listas.index') }}" class="btn btn-success">
                                        Ver listas
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body py-4">
                                    <h5 class="card-title">
                                        Listas de los amigos
                                    </h5>

                                    <p class="card-text">
                                        Explora las listas compartidas por tus amigos.
                                    </p>

                                    <a href="{{ route('listas.amigos') }}" class="btn btn-outline-success">
                                        Ver listas de amigos
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endauth

        @guest
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">

                    <img src="{{ asset('img/minilogo.png') }}" alt="Logo de Lista de la compra" class="img-fluid mb-3"
                        style="max-width: 100px;">

                    <h2>
                        Bienvenido a la lista de la compra
                    </h2>

                    <p class="text-muted">
                        Organiza tus productos y prepara tus compras fácilmente.
                    </p>

                    <p>
                        Inicia sesión o regístrate para gestionar tus listas.
                    </p>


                </div>
            </div>
        @endguest

    </div>

@endsection
