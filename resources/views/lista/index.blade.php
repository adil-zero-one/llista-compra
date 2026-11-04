@extends('layouts.master')

@section('titulo', 'Ver listas')

@section('content')

    <div class="container mt-4">

        <h4>Mis listas y listas compartidas</h4>

        {{-- Mensaje de confirmación --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtro de listas --}}
        <form action="{{ route('lista.index') }}" method="GET" class="mb-3">

            <div class="row align-items-end">

                <div class="col-12 col-md-4">
                    <label for="tipo" class="form-label">Mostrar listas</label>

                    <select name="tipo" id="tipo" class="form-select">
                        <option value="todas" {{ $tipo == 'todas' ? 'selected' : '' }}>
                            Todas las listas
                        </option>

                        <option value="propias" {{ $tipo == 'propias' ? 'selected' : '' }}>
                            Mis listas
                        </option>

                        <option value="compartidas" {{ $tipo == 'compartidas' ? 'selected' : '' }}>
                            Listas compartidas
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-2 mt-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Filtrar
                    </button>
                </div>

                <div class="col-12 col-md-2 mt-2 ms-auto">
                    <a href="{{ route('lista.create') }}" class="btn btn-success w-100">
                        Crear lista
                    </a>
                </div>

            </div>

        </form>

        @if ($arrayListas->isEmpty())

            <div class="alert alert-info">
                No hay listas disponibles.
            </div>
        @else
            {{-- Tabla para tablet y escritorio --}}
            <div class="table-responsive d-none d-md-block">

                <table class="table table-primary table-striped border-light shadow border-0">

                    <thead class="text-center border border-black">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="text-center table-group-divider">

                        @foreach ($arrayListas as $lista)
                            <tr>
                                <td>{{ $lista->id }}</td>

                                <td>{{ $lista->nombre }}</td>

                                <td>
                                    @if ($lista->user_id == Auth::id())
                                        <span class="badge bg-success">Mi lista</span>
                                    @else
                                        <span class="badge bg-info text-dark">
                                            Compartida por {{ $lista->user->name }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-primary btn-sm">
                                        Visualizar
                                    </a>

                                    @if ($lista->user_id == Auth::id())
                                        <a href="{{ route('lista.edit', $lista->id) }}" class="btn btn-warning btn-sm">
                                            Modificar
                                        </a>

                                        <form action="{{ route('lista.destroy', $lista->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta lista?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>

                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Tarjetas para móviles --}}
            <div class="d-md-none">

                @foreach ($arrayListas as $lista)
                    <div class="card shadow-sm mb-3">

                        <div class="card-body">

                            <h5 class="card-title">
                                #{{ $lista->id }} - {{ $lista->nombre }}
                            </h5>

                            <p class="card-text">
                                @if ($lista->user_id == Auth::id())
                                    <span class="badge bg-success">Mi lista</span>
                                @else
                                    <span class="badge bg-info text-dark">
                                        Compartida por {{ $lista->user->name }}
                                    </span>
                                @endif
                            </p>

                            <div class="d-grid gap-2">

                                <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-primary">
                                    Visualizar
                                </a>

                                @if ($lista->user_id == Auth::id())
                                    <a href="{{ route('lista.edit', $lista->id) }}" class="btn btn-warning">
                                        Modificar
                                    </a>

                                    <form action="{{ route('lista.destroy', $lista->id) }}" method="POST"
                                        onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta lista?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger w-100">
                                            Eliminar
                                        </button>

                                    </form>
                                @endif

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

            {{-- Paginación móvil --}}
            <div class="d-flex d-md-none justify-content-center">
                <ul class="pagination pagination-sm">

                    @if ($arrayListas->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">«</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $arrayListas->previousPageUrl() }}">«</a>
                        </li>
                    @endif

                    @for ($pagina = max(1, $arrayListas->currentPage() - 2); $pagina <= min($arrayListas->lastPage(), $arrayListas->currentPage() + 2); $pagina++)
                        <li class="page-item {{ $pagina == $arrayListas->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $arrayListas->url($pagina) }}">{{ $pagina }}</a>
                        </li>
                    @endfor

                    @if ($arrayListas->currentPage() + 2 < $arrayListas->lastPage())
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="{{ $arrayListas->url($arrayListas->lastPage()) }}">
                                {{ $arrayListas->lastPage() }}
                            </a>
                        </li>
                    @endif

                    @if ($arrayListas->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $arrayListas->nextPageUrl() }}">»</a>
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
                {{ $arrayListas->links() }}
            </div>

        @endif

    </div>

@endsection
