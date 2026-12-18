@extends('layouts.master')

@section('titulo', 'Compartir lista - Lista de la compra')

{{-- los errores (email no registrado, ya compartida...) salen en el resumen de arriba (partials/flash) --}}
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <nav aria-label="Ruta de navegación">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('lista.index') }}" class="link-success">Mis listas</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('lista.show', $lista->id) }}" class="link-success">{{ $lista->nombre }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Compartir</li>
                </ol>
            </nav>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Compartir «{{ $lista->nombre }}»</h1>
                    <p class="text-body-secondary mb-4">La otra persona tiene que estar registrada con ese correo.</p>

                    <form action="{{ route('lista.compartir', $lista->id) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input id="email" name="email" type="email" required autofocus autocomplete="off"
                                placeholder="usuario@correo.com" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror">
                        </div>

                        {{-- radios en vez de un desplegable: se ven las dos opciones y su explicacion de un vistazo --}}
                        <fieldset class="mb-4">
                            <legend class="form-label fs-6">¿Qué puede hacer?</legend>

                            <div class="form-check mb-2">
                                {{-- queda marcado lo que se eligio antes de un error; la primera vez, "ver" --}}
                                <input class="form-check-input" type="radio" name="permiso" id="permiso-ver" value="ver"
                                    {{ old('permiso', 'ver') === 'ver' ? 'checked' : '' }}>
                                <label class="form-check-label" for="permiso-ver">
                                    <span class="fw-medium">Solo ver</span>
                                    <span class="d-block small text-body-secondary">Puede consultar la lista, pero no cambiarla.</span>
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="permiso" id="permiso-editar" value="editar"
                                    {{ old('permiso') === 'editar' ? 'checked' : '' }}>
                                <label class="form-check-label" for="permiso-editar">
                                    <span class="fw-medium">Ver y editar</span>
                                    <span class="d-block small text-body-secondary">Puede añadir y quitar productos y marcarlos como completados.</span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-people me-1" aria-hidden="true"></i>Compartir lista
                            </button>
                            <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-outline-secondary">Cancelar</a>
                            <a href="{{ route('lista.compartidos', $lista->id) }}" class="btn btn-link link-success ms-md-auto">Ver quién tiene acceso</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
