@extends('layouts.master')

@section('titulo', 'Renombrar lista - Lista de la compra')
@section('errores_inline', '1')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <nav aria-label="Ruta de navegación">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('lista.index') }}" class="link-success">Mis listas</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('lista.show', $lista->id) }}" class="link-success">{{ $lista->nombre }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Renombrar</li>
                </ol>
            </nav>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4">Renombrar lista</h1>

                    <form method="POST" action="{{ route('lista.update', $lista->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nombre" class="form-label">Nombre de la lista</label>
                            {{-- old('nombre', $lista->nombre): lo que escribiste si hubo un error; si no, el nombre actual --}}
                            <input id="nombre" name="nombre" type="text" maxlength="40" required autofocus autocomplete="off"
                                value="{{ old('nombre', $lista->nombre) }}" aria-describedby="ayuda-nombre"
                                class="form-control @error('nombre') is-invalid @enderror">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="ayuda-nombre" class="form-text">Máximo 40 caracteres.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">Guardar cambios</button>
                            <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
