@extends('layouts.master')

@section('titulo', 'Productos')

@section('content')

    <div class="container mt-4">

        <h4>Catálogo de productos</h4>

        {{-- Filtro por categoría --}}
        <form action="{{ route('producto.index') }}" method="GET" class="mb-3">

            <div class="row align-items-end">

                <div class="col-12 col-md-4">
                    <label for="categoria_id" class="form-label">Categoría</label>

                    <select name="categoria_id" id="categoria_id" class="form-select">

                        <option value="">Todos los productos</option>

                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ $categoriaId == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-12 col-md-2 mt-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Filtrar
                    </button>
                </div>

            </div>

        </form>

        @if ($arrayProductos->isEmpty())

            <div class="alert alert-info">
                No hay productos en esta categoría.
            </div>
        @else
            {{-- Tabla para pantallas medianas y grandes --}}
            <div class="table-responsive d-none d-md-block">

                <table class="table table-primary table-striped border-light shadow border-0">

                    <thead class="text-center border border-black">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nombre de categoría</th>
                            <th scope="col">Nombre de producto</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="text-center table-group-divider">

                        @foreach ($arrayProductos as $producto)
                            <tr>
                                <td>{{ $producto->id }}</td>

                                <td>{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</td>

                                <td>{{ $producto->nombre }}</td>

                                <td>
                                    <a href="{{ route('producto.show', ['id' => $producto->id]) }}" class="btn btn-primary">
                                        Visualizar
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Tarjetas para móviles --}}
            <div class="d-md-none">

                @foreach ($arrayProductos as $producto)
                    <div class="card shadow-sm mb-3">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $producto->nombre }}
                            </h5>

                            <p class="card-text mb-2">
                                <strong>ID:</strong> #{{ $producto->id }}
                            </p>

                            <p class="card-text mb-3">
                                <strong>Categoría:</strong>
                                {{ $producto->categoria?->nombre ?? 'Sin categoría' }}
                            </p>

                            <a href="{{ route('producto.show', ['id' => $producto->id]) }}" class="btn btn-primary w-100">
                                Visualizar
                            </a>

                        </div>

                    </div>
                @endforeach

            </div>

<div class="paginacion-fija">

    {{-- Paginación móvil --}}
    <div class="d-flex d-md-none justify-content-center">
        <ul class="pagination pagination-sm mb-0">

            {{-- Anterior --}}
            @if ($arrayProductos->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">«</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $arrayProductos->previousPageUrl() }}">«</a>
                </li>
            @endif

            {{-- Dos páginas anteriores, página actual y dos siguientes --}}
            @for ($pagina = max(1, $arrayProductos->currentPage() - 2);
                  $pagina <= min($arrayProductos->lastPage(), $arrayProductos->currentPage() + 2);
                  $pagina++)

                <li class="page-item {{ $pagina == $arrayProductos->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $arrayProductos->url($pagina) }}">
                        {{ $pagina }}
                    </a>
                </li>
            @endfor

            {{-- Última página --}}
            @if ($arrayProductos->currentPage() + 2 < $arrayProductos->lastPage())
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>

                <li class="page-item">
                    <a class="page-link" href="{{ $arrayProductos->url($arrayProductos->lastPage()) }}">
                        {{ $arrayProductos->lastPage() }}
                    </a>
                </li>
            @endif

            {{-- Siguiente --}}
            @if ($arrayProductos->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $arrayProductos->nextPageUrl() }}">»</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">»</span>
                </li>
            @endif

        </ul>
    </div>

    {{-- Paginación escritorio --}}
    <div class="d-none d-md-flex justify-content-center">
        {{ $arrayProductos->links() }}
    </div>

</div>

        @endif

    </div>

@endsection
