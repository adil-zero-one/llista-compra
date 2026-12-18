@extends('layouts.master')

@section('titulo', 'Productos - Lista de la compra')

{{--
    variables que manda ProductoController@index:
      $arrayProductos: productos paginados (con su categoria)
      $categorias: todas las categorias (para el filtro)
      $categoriaId / $q: filtros actuales
      $listasDisponibles: MIS listas donde puedo añadir productos (propias + compartidas con permiso de edicion)
--}}
@section('content')

    <h1 class="h3 mb-1">Catálogo de productos</h1>
    <p class="text-body-secondary mb-4">Busca un producto y añádelo directamente a una de tus listas.</p>

    {{-- ============ BUSCADOR + CATEGORIA ============ --}}
    <form action="{{ route('producto.index') }}" method="GET" role="search" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md">
                    <label for="q" class="form-label mb-1">Buscar por nombre</label>
                    <div class="input-group">
                        <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                        <input id="q" type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Ej.: leche">
                    </div>
                </div>

                <div class="col-8 col-md-4">
                    <label for="categoria_id" class="form-label mb-1">Categoría</label>
                    <select name="categoria_id" id="categoria_id" class="form-select">
                        <option value="">Todas las categorías</option>
                        @foreach ($categorias as $categoria)
                            {{-- @selected deja marcada la categoria por la que se esta filtrando --}}
                            <option value="{{ $categoria->id }}" @selected($categoriaId == $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-4 col-md-auto">
                    <button type="submit" class="btn btn-success w-100">Filtrar</button>
                </div>
            </div>
        </div>
    </form>

    {{-- no tiene listas donde añadir: se lo decimos una vez, arriba, en vez de en cada tarjeta --}}
    @if ($listasDisponibles->isEmpty())
        <div class="alert alert-info d-flex flex-wrap align-items-center gap-2" role="note">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            <span class="me-auto">Para añadir productos necesitas una lista.</span>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalNuevaLista">
                Crear una lista
            </button>
        </div>
    @endif

    @if ($arrayProductos->isEmpty())

        <div class="vacio text-center p-5">
            <i class="bi bi-search fs-1 text-success" aria-hidden="true"></i>
            <p class="fw-medium mb-1">No hemos encontrado productos con esos filtros</p>
            <a href="{{ route('producto.index') }}" class="btn btn-outline-success btn-sm mt-2">Quitar los filtros</a>
        </div>

    @else

        <p class="text-body-secondary small mb-3" aria-live="polite">
            Mostrando {{ $arrayProductos->firstItem() }}-{{ $arrayProductos->lastItem() }} de {{ $arrayProductos->total() }}
            {{ $arrayProductos->total() === 1 ? 'producto' : 'productos' }}
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            @foreach ($arrayProductos as $producto)
                <div class="col">
                    <article class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h2 class="h6 card-title mb-1">
                                <a href="{{ route('producto.show', ['id' => $producto->id]) }}" class="text-decoration-none text-body">
                                    {{ $producto->nombre }}
                                </a>
                            </h2>
                            {{-- ?-> evita el error si el producto no tiene categoria, y ?? pone el texto alternativo --}}
                            <span class="badge text-bg-light border">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</span>
                        </div>

                        @if ($listasDisponibles->isNotEmpty())
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <form action="{{ route('producto.addLista', $producto->id) }}" method="POST">
                                    @csrf
                                    {{-- hay un formulario por producto: el id del producto hace que cada id del HTML sea unico.
                                         visually-hidden = la etiqueta no se ve, pero la leen los lectores de pantalla --}}
                                    <label for="lista-{{ $producto->id }}" class="visually-hidden">
                                        Lista donde añadir {{ $producto->nombre }}
                                    </label>
                                    <select id="lista-{{ $producto->id }}" name="lista_id" class="form-select form-select-sm mb-2" required>
                                        <option value="" selected disabled>Elige una lista…</option>
                                        @foreach ($listasDisponibles as $lista)
                                            <option value="{{ $lista->id }}">{{ $lista->nombre }}</option>
                                        @endforeach
                                    </select>

                                    <div class="input-group input-group-sm">
                                        <label for="cantidad-{{ $producto->id }}" class="visually-hidden">Cantidad de {{ $producto->nombre }}</label>
                                        <input id="cantidad-{{ $producto->id }}" type="number" name="cantidad" min="1" value="1"
                                            required class="form-control" style="max-width: 5rem;">
                                        <button type="submit" class="btn btn-success flex-grow-1">
                                            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Añadir
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </article>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{-- links() dibuja los botones de la paginacion --}}
            {{ $arrayProductos->links() }}
        </div>

    @endif

@endsection
