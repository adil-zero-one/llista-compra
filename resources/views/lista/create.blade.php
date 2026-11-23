@extends('layouts.master')

@section('titulo', 'Nueva lista - Lista de la compra')
{{-- esta pagina pinta el error debajo del campo: el resumen de arriba (partials/flash) no hace falta --}}
@section('errores_inline', '1')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <nav aria-label="Ruta de navegación">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('lista.index') }}" class="link-success">Mis listas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nueva lista</li>
                </ol>
            </nav>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4">Nueva lista</h1>

                    <form method="POST" action="{{ route('lista.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="nombre" class="form-label">Nombre de la lista</label>
                            <input id="nombre" name="nombre" type="text" maxlength="40" required autofocus autocomplete="off"
                                value="{{ old('nombre') }}" placeholder="Ej.: Compra semanal"
                                aria-describedby="ayuda-nombre"
                                class="form-control @error('nombre') is-invalid @enderror">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="ayuda-nombre" class="form-text">Máximo 40 caracteres.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">Crear lista</button>
                            <a href="{{ route('lista.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
