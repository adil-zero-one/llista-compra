@extends('layouts.master')

@section('titulo', 'Compartir lista')

@section('content')

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow border-0">
                    <div class="card-body">

                        <h4 class="mb-4">Compartir lista: {{ $lista->nombre }}</h4>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('lista.compartir', $lista->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Correo electrónico
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    placeholder="usuario@correo.com"
                                    value="{{ old('email') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="permiso" class="form-label">
                                    Permiso
                                </label>

                                <select name="permiso" id="permiso" class="form-select" required>
                                    <option value="ver" {{ old('permiso', 'ver') == 'ver' ? 'selected' : '' }}>
                                        Solo visualizar
                                    </option>

                                    <option value="editar" {{ old('permiso') == 'editar' ? 'selected' : '' }}>
                                        Visualizar y editar
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Compartir lista
                            </button>

                            <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-secondary">
                                Volver
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection