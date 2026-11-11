@extends('layouts.master')

@section('titulo', 'Mi panel - Lista de la compra')

@section('content')

    <div class="py-4">

        {{-- CABECERA --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Hola, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
                <p class="text-muted mb-0">
                    {{-- count() cuenta los elementos de la coleccion que nos manda el controlador segun si hay una lista o mas
                    mostramos en plural o singular --}}
                    {{ $misListas->count() }} {{ $misListas->count() === 1 ? 'lista propia' : 'listas propias' }}
                    y {{ $listasCompartidas->count() }}
                    {{ $listasCompartidas->count() === 1 ? 'compartida contigo' : 'compartidas contigo' }}.
                </p>
            </div>

            <a href="{{ route('lista.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i>Nueva lista
            </a>
        </div>

        {{-- LISTAS QUE HE CREADO YO  --}}
        <section class="mb-5">
            <h2 class="h5 mb-3">Mis listas</h2>

            {{-- @forelse = foreach + un bloque @empty para cuando no hay elementos --}}
            <div class="row row-cols-1 row-cols-md-2 g-3">
                @forelse ($misListas as $lista)
                    @include('partials.list-card', ['lista' => $lista, 'compartida' => false])
                @empty
                    <div class="col-12">
                        <div class="rounded-3 bg-white p-4 text-center" style="border: 2px dashed var(--bs-border-color);">
                            <p class="mb-2">Todavía no has creado ninguna lista.</p>
                            <a href="{{ route('lista.create') }}" class="btn btn-outline-success btn-sm">
                                Crear mi primera lista
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- LISTAS COMPARTIDAS CONMIGO --}}
        <section>
            <h2 class="h5 mb-3">Compartidas conmigo</h2>

            <div class="row row-cols-1 row-cols-md-2 g-3">
                @forelse ($listasCompartidas as $lista)
                    @include('partials.list-card', ['lista' => $lista, 'compartida' => true])
                @empty
                    <div class="col-12">
                        <div class="rounded-3 bg-white p-4 text-center text-muted"
                            style="border: 2px dashed var(--bs-border-color);">
                            Cuando alguien comparta una lista contigo, aparecerá aquí.
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

    </div>

@endsection
