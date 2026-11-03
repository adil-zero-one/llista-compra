@extends('layouts.master')

@section('titulo', 'Usuarios compartidos')

@section('content')

    <div class="container mt-4">

        <h3>Usuarios con acceso a: {{ $lista->nombre }}</h3>

        <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-secondary mb-3">
            Volver a la lista
        </a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($usuarios->isEmpty())
            <div class="alert alert-info">
                Esta lista todavía no está compartida con nadie.
            </div>
        @else
            <div class="card">
                <div class="card-body">

                    @foreach ($usuarios as $usuario)
                        <div class="border-bottom py-3">

                            <h5>{{ $usuario->name }}</h5>
                            <p>{{ $usuario->email }}</p>

                            <form
                                action="{{ route('lista.compartidos.actualizar', [$lista->id, $usuario->id]) }}"
                                method="POST"
                                class="d-flex gap-2 mb-2">

                                @csrf
                                @method('PUT')

                                <select name="permiso" class="form-select">
                                    <option value="ver"
                                        {{ $usuario->pivot->permiso == 'ver' ? 'selected' : '' }}>
                                        Solo visualizar
                                    </option>

                                    <option value="editar"
                                        {{ $usuario->pivot->permiso == 'editar' ? 'selected' : '' }}>
                                        Visualizar y editar
                                    </option>
                                </select>

                                <button type="submit" class="btn btn-primary">
                                    Guardar
                                </button>

                            </form>

                            <form
                                action="{{ route('lista.compartidos.eliminar', [$lista->id, $usuario->id]) }}"
                                method="POST"
                                onsubmit="return confirm('¿Quieres retirar el acceso a este usuario?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Retirar acceso
                                </button>

                            </form>

                        </div>
                    @endforeach

                </div>
            </div>

            <div class="d-flex justify-content-center paginacion-listas">
                {{ $usuarios->links() }}
            </div>

        @endif

    </div>

@endsection