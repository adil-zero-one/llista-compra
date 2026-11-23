{{-- @extends = "usa layouts/master.blade.php como esqueleto de la pagina" (navbar + bootstrap) 
en vez de layouts.app la antigua de pruebas --}}
@extends('layouts.master')

@section('titulo', 'Iniciar sesión - Lista de la compra')
@section('errores_inline', '1')

@section('content')
    <div class="row justify-content-center py-5">
        <div class="col-md-8 col-lg-5 col-xl-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <img src="{{ asset('img/logo-mark.svg') }}" alt="" width="56" height="56">
                        <h1 class="h4 mt-2">Iniciar sesión</h1>
                        <p class="text-muted small mb-0">Entra para ver tus listas</p>
                    </div>

                    {{-- método de login 1: google --}}
                    @include('auth.partials.google-button')

                    <div class="d-flex align-items-center gap-3 my-3 text-muted small">
                        <hr class="flex-grow-1 m-0"> o <hr class="flex-grow-1 m-0">
                    </div>

                    {{-- método de login 2: email + contraseña --}}
                    <form method="POST" action="{{ route('login') }}">
                        {{-- @csrf añade un token oculto. sin él, laravel responde "419 Page Expired" --}}
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            {{-- old('email') vuelve a rellenar el campo si la validación falla.
                                 @error('email') is-invalid @enderror pinta el borde rojo SOLO si ese campo tiene error --}}
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input id="password" name="password" type="password" required
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Iniciar sesión</button>
                    </form>

                    <p class="mt-4 mb-0 text-center small text-muted">
                        ¿Todavía no tienes cuenta?
                        <a href="{{ route('register') }}" class="link-success">Regístrate</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
@endsection
