@extends('layouts.master')

@section('titulo', 'Mostrar lista')

@section('content')

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="card shadow border-0">
                <div class="card-body text-center">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <h5>#{{ $lista->id }} - {{ $lista->nombre }}</h5>

                    <br>

                    <a class="btn btn-secondary" href="{{ route('lista.index') }}">
                        Volver
                    </a>

                    @if ($puedeEditar)
                        <a class="btn btn-warning" href="{{ route('lista.edit', $lista->id) }}">
                            Modificar
                        </a>

                        <form action="{{ route('lista.destroy', $lista->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger" type="submit">
                                Eliminar
                            </button>
                        </form>
                    @endif

                    @if ($lista->user_id == Auth::id())
                        <a href="{{ route('lista.compartir.form', $lista->id) }}" class="btn btn-primary">
                            Compartir lista
                        </a>

                        <a href="{{ route('lista.compartidos', $lista->id) }}" class="btn btn-info">
                            Gestionar usuarios
                        </a>
                    @endif

                    <hr>

                    @if ($puedeEditar)
                        <hr>

                        <h5>Añadir productos</h5>

                        {{-- Seleccionar categoría --}}
                        <form action="{{ route('lista.show', $lista->id) }}" method="GET">

                            <div class="row align-items-end">

                                <div class="col-md-8 mb-3">
                                    <label for="categoria_id" class="form-label">Categoría</label>

                                    <select name="categoria_id" id="categoria_id" class="form-select" required>
                                        <option value="">Selecciona una categoría</option>

                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->id }}"
                                                {{ $categoriaId == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Buscar productos
                                    </button>
                                </div>

                            </div>
                        </form>

                        {{-- Mostrar productos de la categoría seleccionada --}}
                        @if ($categoriaId)

                            @if ($productos->isEmpty())
                                <div class="alert alert-info">
                                    No hay productos disponibles en esta categoría.
                                </div>
                            @else
                                <form action="{{ route('lista.addProducto', $lista->id) }}" method="POST">
                                    @csrf

                                    <div class="row align-items-end">

                                        <div class="col-md-6 mb-3">
                                            <label for="producto_id" class="form-label">Producto</label>

                                            <select name="producto_id" id="producto_id" class="form-select" required>
                                                <option value="">Selecciona un producto</option>

                                                @foreach ($productos as $producto)
                                                    <option value="{{ $producto->id }}">
                                                        {{ $producto->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label for="cantidad" class="form-label">Cantidad</label>

                                            <input type="number" name="cantidad" id="cantidad" class="form-control"
                                                min="1" value="{{ old('cantidad', 1) }}" required>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <button type="submit" class="btn btn-success w-100">
                                                Añadir producto
                                            </button>
                                        </div>

                                    </div>
                                </form>

                            @endif

                        @endif
                    @endif



                    <h5>Productos</h5>

                    @if ($lista->productos->isEmpty())
                        <p>No hay productos en esta lista</p>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Completado</th>
                                    <th>Nombre</th>
                                    <th>Categoria</th>
                                    <th>Cantidad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($lista->productos as $producto)
                                    <tr>
                                        <td>
                                            @if ($puedeEditar)
                                                <form
                                                    action="{{ route('lista.producto.toggle', [$lista->id, $producto->id]) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="checkbox" class="form-check-input"
                                                        aria-label="Marcar {{ $producto->nombre }} como completado"
                                                        onchange="this.form.submit()"
                                                        @if ($producto->pivot->completado) checked @endif>
                                                </form>
                                            @else
                                                @if ($producto->pivot->completado)
                                                    <span class="badge bg-success">Completado</span>
                                                @else
                                                    <span class="badge bg-secondary">Pendiente</span>
                                                @endif
                                            @endif
                                        </td>

                                        <td>
                                            <span
                                                @if ($producto->pivot->completado) class="text-decoration-line-through text-muted" @endif>
                                                {{ $producto->nombre }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $producto->categoria?->nombre ?? 'Sin categoría' }}
                                        </td>

                                        <td>{{ $producto->pivot->cantidad }}</td>

                                        <td>
                                            @if ($puedeEditar)
                                                <form
                                                    action="{{ route('lista.removeProducto', [$lista->id, $producto->id]) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <div class="d-flex align-items-center gap-2">

                                                        {{-- Elegir cuántas unidades eliminar --}}
                                                        <input type="number" name="cantidad"
                                                            class="form-control form-control-sm" min="1"
                                                            max="{{ $producto->pivot->cantidad }}" value="1"
                                                            style="width: 75px;" required>

                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            Quitar
                                                        </button>

                                                    </div>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div>
        </div>
        {{-- Paginación móvil --}}
        <div class="d-flex d-md-none justify-content-center">
            <ul class="pagination pagination-sm mb-0">

                @if ($productosLista->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">«</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $productosLista->previousPageUrl() }}">«</a>
                    </li>
                @endif

                @for ($pagina = max(1, $productosLista->currentPage() - 2); $pagina <= min($productosLista->lastPage(), $productosLista->currentPage() + 2); $pagina++)
                    <li class="page-item {{ $pagina == $productosLista->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $productosLista->url($pagina) }}">{{ $pagina }}</a>
                    </li>
                @endfor

                @if ($productosLista->currentPage() + 2 < $productosLista->lastPage())
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="{{ $productosLista->url($productosLista->lastPage()) }}">
                            {{ $productosLista->lastPage() }}
                        </a>
                    </li>
                @endif

                @if ($productosLista->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $productosLista->nextPageUrl() }}">»</a>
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
            {{ $productosLista->links() }}
        </div>

    @endsection
