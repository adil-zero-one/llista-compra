@extends('layouts.master')

@section('titulo', 'Mis listas - Lista de la compra')

{{--
    variables que manda ListaController@index:
      $arrayListas : listas paginadas (ya filtradas, buscadas y ordenadas)
      $tipo        : 'todas' | 'propias' | 'compartidas'   (pestaña activa)
      $q           : texto buscado
      $orden       : 'recientes' | 'antiguas' | 'nombre'
      $totales     : ['todas' => n, 'propias' => n, 'compartidas' => n]  (numeros de las pestañas)
--}}
@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Mis listas</h1>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalNuevaLista">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva lista
        </button>
    </div>

    {{-- ============ PESTAÑAS: Todas / Mías / Compartidas ============ --}}
    @php
        $pestanas = [
            'todas' => 'Todas',
            'propias' => 'Mías',
            'compartidas' => 'Compartidas conmigo',
        ];
        // al cambiar de pestaña conservamos la busqueda y el orden (array_filter quita los valores vacios)
        $conservar = array_filter(['q' => $q, 'orden' => $orden !== 'recientes' ? $orden : null]);
    @endphp

    <nav aria-label="Tipo de lista">
        <ul class="nav nav-pills mb-3 gap-1">
            @foreach ($pestanas as $clave => $texto)
                <li class="nav-item">
                    {{-- array_merge junta la pestaña con la busqueda y el orden para formar la URL --}}
                    <a class="nav-link {{ $tipo === $clave ? 'active' : '' }}"
                        href="{{ route('lista.index', array_merge(['tipo' => $clave], $conservar)) }}"
                        @if ($tipo === $clave) aria-current="page" @endif>
                        {{ $texto }}
                        <span class="badge {{ $tipo === $clave ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $totales[$clave] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- ============ BUSCADOR + ORDEN ============ --}}
    <form method="GET" action="{{ route('lista.index') }}" role="search" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            {{-- mantenemos la pestaña elegida al buscar --}}
            <input type="hidden" name="tipo" value="{{ $tipo }}">

            <div class="row g-2 align-items-end">
                <div class="col-12 col-md">
                    <label for="q" class="form-label mb-1">Buscar por nombre</label>
                    <div class="input-group">
                        <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                        <input id="q" type="search" name="q" value="{{ $q }}" class="form-control"
                            placeholder="Ej.: semanal">
                    </div>
                </div>

                <div class="col-8 col-md-3">
                    <label for="orden" class="form-label mb-1">Ordenar por</label>
                    <select id="orden" name="orden" class="form-select">
                        <option value="recientes" @selected($orden === 'recientes')>Más recientes</option>
                        <option value="antiguas" @selected($orden === 'antiguas')>Más antiguas</option>
                        <option value="nombre" @selected($orden === 'nombre')>Nombre (A-Z)</option>
                    </select>
                </div>

                <div class="col-4 col-md-auto">
                    <button type="submit" class="btn btn-success w-100">Aplicar</button>
                </div>
            </div>
        </div>
    </form>

    {{-- ============ RESULTADOS ============ --}}
    @if ($arrayListas->isEmpty())

        <div class="vacio text-center p-5">
            <i class="bi bi-card-checklist fs-1 text-success" aria-hidden="true"></i>

            @if ($q !== '')
                <p class="fw-medium mb-1">No hay listas que coincidan con «{{ $q }}»</p>
                <a href="{{ route('lista.index', ['tipo' => $tipo]) }}" class="btn btn-outline-success btn-sm mt-2">Quitar la búsqueda</a>
            @elseif ($tipo === 'compartidas')
                <p class="fw-medium mb-1">Nadie ha compartido ninguna lista contigo todavía</p>
                <p class="text-body-secondary mb-0">Cuando lo hagan, aparecerá aquí.</p>
            @else
                <p class="fw-medium mb-1">Todavía no tienes ninguna lista</p>
                <button type="button" class="btn btn-success mt-2" data-bs-toggle="modal" data-bs-target="#modalNuevaLista">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Crear mi primera lista
                </button>
            @endif
        </div>

    @else

        {{-- aria-live="polite": el lector de pantalla anuncia el resultado cuando cambia --}}
        <p class="text-body-secondary small mb-3" aria-live="polite">
            Mostrando {{ $arrayListas->firstItem() }}-{{ $arrayListas->lastItem() }} de {{ $arrayListas->total() }}
            {{ $arrayListas->total() === 1 ? 'lista' : 'listas' }}
        </p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @foreach ($arrayListas as $lista)
                @include('partials.list-card', [
                    'lista' => $lista,
                    // si el propietario NO soy yo, es una lista compartida conmigo
                    'compartida' => $lista->user_id != Auth::id(),
                    'acciones' => true,
                ])
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $arrayListas->links() }}
        </div>

    @endif

@endsection
