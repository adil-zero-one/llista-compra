@extends('layouts.master')

@section('titulo', 'Mi panel - Lista de la compra')

{{--
    variables que manda DashboardController@index:
      $misListas: listas que he creado yo
      $listasCompartidas: listas que otros han compartido conmigo
--}}
@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Hola, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
            <p class="text-body-secondary mb-0">
                {{-- count() cuenta los elementos de la coleccion que nos manda el controlador --}}
                {{ $misListas->count() }} {{ $misListas->count() === 1 ? 'lista propia' : 'listas propias' }}
                y {{ $listasCompartidas->count() }}
                {{ $listasCompartidas->count() === 1 ? 'compartida contigo' : 'compartidas contigo' }}.
            </p>
        </div>
        <a href="{{ route('lista.index') }}" class="link-success fw-medium">
            Ver todas las listas <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    {{-- crear una lista: nombre + Intro --}}
    <div class="mb-5">
        @include('partials.form-lista-rapida')
    </div>

    {{-- LISTAS QUE HE CREADO YO  --}}
    <section class="mb-5" aria-labelledby="titulo-mis-listas">
        <h2 class="h5 mb-3" id="titulo-mis-listas">Mis listas</h2>

        {{-- @forelse = foreach + un bloque @empty para cuando no hay elementos --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @forelse ($misListas as $lista)
                @include('partials.list-card', ['lista' => $lista, 'compartida' => false])
            @empty
                <div class="col-12">
                    <div class="vacio text-center p-4">
                        <i class="bi bi-card-checklist fs-1 text-success" aria-hidden="true"></i>
                        <p class="fw-medium mb-1">Todavía no tienes ninguna lista</p>
                        <p class="text-body-secondary mb-0">Escribe un nombre arriba y pulsa «Crear lista» para empezar.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- LISTAS COMPARTIDAS CONMIGO  --}}
    <section aria-labelledby="titulo-compartidas">
        <h2 class="h5 mb-3" id="titulo-compartidas">Compartidas conmigo</h2>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @forelse ($listasCompartidas as $lista)
                @include('partials.list-card', ['lista' => $lista, 'compartida' => true])
            @empty
                <div class="col-12">
                    <div class="vacio text-center p-4 text-body-secondary">
                        Cuando alguien comparta una lista contigo, aparecerá aquí.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

@endsection
