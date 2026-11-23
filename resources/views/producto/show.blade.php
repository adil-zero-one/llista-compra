@extends('layouts.master')

@section('titulo', $producto->nombre . ' - Lista de la compra')

{{--
    variables que manda ProductoController@show:
      $producto: el producto (con su categoria)
      $listasDisponibles: mis listas donde puedo añadirlo
--}}
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <nav aria-label="Ruta de navegación">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('producto.index') }}" class="link-success">Productos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $producto->nombre }}</li>
                </ol>
            </nav>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h1 class="h3 mb-2">{{ $producto->nombre }}</h1>
                    <span class="badge text-bg-light border mb-4">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</span>

                    <h2 class="h5">Añadir a una lista</h2>

                    @if ($listasDisponibles->count() > 0)

                        <form action="{{ route('producto.addLista', $producto->id) }}" method="POST">
                            @csrf

                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-sm">
                                    <label for="lista_id" class="form-label">Lista</label>
                                    <select id="lista_id" name="lista_id" class="form-select" required>
                                        <option value="" selected disabled>Elige una lista…</option>
                                        @foreach ($listasDisponibles as $lista)
                                            <option value="{{ $lista->id }}">{{ $lista->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 col-sm-3">
                                    <label for="cantidad" class="form-label">Cantidad</label>
                                    <input id="cantidad" type="number" name="cantidad" class="form-control" min="1" value="1" required>
                                </div>

                                <div class="col-6 col-sm-auto">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Añadir
                                    </button>
                                </div>
                            </div>
                        </form>

                    @else

                        <p class="text-body-secondary">No tienes listas donde añadir productos todavía.</p>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalNuevaLista">
                            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Crear una lista
                        </button>

                    @endif

                </div>
            </div>

            <a href="{{ route('producto.index') }}" class="btn btn-link link-success mt-3 px-0">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Volver al catálogo
            </a>
        </div>
    </div>
@endsection
