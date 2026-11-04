@extends('layouts.master')

@section('titulo', 'Producto')

@section('content')

    <div class="container mt-4 bg-warning-subtle">
        <div class="row justify-content-center">
            <div class="card shadow border-0">
                <div class="card-body text-center">

                    <h3>
                        <b>{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</b> :
                        #{{ $producto->id }} - {{ $producto->nombre }}
                    </h3>

                    <hr>

                    <a class="btn btn-primary" href="{{ route('producto.index') }}">
                        Volver
                    </a>

                    <hr>

                    <h5>Añadir a una lista</h5>

                    @if ($listasDisponibles->count() > 0)

                        <form action="{{ route('producto.addLista', $producto->id) }}" method="POST">
                            @csrf

                            <div class="row justify-content-center">

                                <div class="col-md-5 mb-2">
                                    <select name="lista_id" class="form-select" required>
                                        <option value="">Selecciona una lista</option>

                                        @foreach ($listasDisponibles as $lista)
                                            <option value="{{ $lista->id }}">
                                                {{ $lista->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 mb-2">
                                    <input type="number" name="cantidad" class="form-control" min="1" value="1"
                                        required>
                                </div>

                                <div class="col-md-2 mb-2">
                                    <button type="submit" class="btn btn-success w-100">
                                        Añadir
                                    </button>
                                </div>

                            </div>
                        </form>
                    @else
                        <p>No tienes listas disponibles para añadir productos.</p>
                        <a href="{{ route('lista.create') }}" class="btn btn-success">
                            Crear lista
                        </a>
                    @endif

                </div>
            </div>
        </div>
    </div>

@endsection
