@extends('layouts.master')

@section('titulo', 'Crear cuenta - Lista de la compra')
@section('errores_inline', '1')

@section('content')
    <div class="row justify-content-center py-5">
        <div class="col-md-8 col-lg-5 col-xl-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <img src="{{ asset('img/logo-mark.svg') }}" alt="" width="56" height="56">
                        <h1 class="h4 mt-2">Crear cuenta</h1>
                    </div>

                    @include('auth.partials.google-button')

                    <div class="d-flex align-items-center gap-3 my-3 text-muted small">
                        <hr class="flex-grow-1 m-0"> o <hr class="flex-grow-1 m-0">
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="40" required autofocus
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input id="password" name="password" type="password" required aria-describedby="passwordHelp"
                                   class="form-control @error('password') is-invalid @enderror">
                            <div id="passwordHelp" class="form-text">Mínimo 8 caracteres.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            {{-- el nombre "password_confirmation" es el que busca la regla `confirmed` --}}
                            <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                   class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Crear cuenta</button>
                    </form>

                    <p class="mt-4 mb-0 text-center small text-muted">
                        ¿Ya tienes cuenta?
                        <a href="{{ route('login') }}" class="link-success">Inicia sesión</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
@endsection
