@extends('layouts.master')

@section('titulo', 'Mi perfil - Lista de la compra')
{{-- los errores salen debajo de cada campo: no hace falta el resumen de arriba (partials/flash) --}}
@section('errores_inline', '1')

{{-- variables que manda el ProfileController:
$user: el usuario logeado

$tienePassword: true si tiene contraseña (los usuarios que solo entran con google no)
--}}

@section('content')
    <div class="py-4">
        <h1 class="h3 mb-4">Mi perfil</h1>
        {{-- mensaje confirmacion with success.. viene del profilecontroller --}}
{{--         @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif --}}

        <div class="row g-4">
            {{-- columna izquierda: resumen --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        @include('partials.avatar', ['user' => $user, 'size' => 96])
                        <h2 class="h5 mt-3 mb-0">{{ $user->name }}</h2>
                        <p class="text-muted mb-3">{{ $user->email }}</p>
                        {{-- como puede entrar este usuario: los dos metodos del login de la actividad --}}
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if ($user->google_id)
                                <span class="badge text-bg-light border"><i class="bi-bi-google me-1"></i>Google</span>
                            @endif
                            @if ($tienePassword)
                                <span class="badge text-bg-light border"><i class="bi-bi-key me-1"></i>Correo y
                                    contraseña</span>
                            @endif
                        </div>
                        @if ($user->google_id)
                            <p class="small text-muted mt-3 mb-0">
                                La foto viene de tu cuenta de Google. Para cambiarla, cámbiala allí.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
            {{-- columna derecha: formularios --}}
            <div class="col-lg-8">
                {{-- datos personlaes --}}

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3">Datos personales</h2>
                        <form action="{{ route('profile.update') }}" method="post">
                            @csrf
                            {{-- los formularios HTML solo envían GET o POST. @method('PUT') añade un campo oculto
                                 para que laravel lo trate como PUT (es lo que pide la ruta profile.update) --}}
                            @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input type="text" id="name" name="name" maxlength="40" required
                                    value="{{ old('name', $user->name) }}" class="form-control"
                                    @error('name') is-invalid @enderror>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                {{-- old('email', $user->email): si el formulario falló, el valor que escribió;
                                     si es la primera vez, el que ya tiene guardado --}}
                                <input id="email" name="email" type="email" required
                                    value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email') is-invalid @enderror">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success">Guardar cambios</button>


                        </form>
                    </div>
                </div>

                {{-- contraseña --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="h5 {{ $tienePassword ? 'mb-3' : 'mb-1' }}">
                            {{ $tienePassword ? 'Cambiar contraseña' : 'Crear una contraseña' }}
                        </h2>
                        {{-- los usuarios de google no tienen contraseña: se lo explicamos --}}
                        @if (!$tienePassword)
                            <p class="text-muted small mb-3">
                                Ahora entras solo con Google. Si creas una contraseña, también podrás entrar con tu correo.
                            </p>
                        @endif

                        {{-- este formulario envia a ProfileController@updatePassword (PUT /perfil/password) --}}
                        <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- solo pedimos la contraseña actual si ya tiene una --}}
                        @if ($tienePassword)
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Contraseña actual</label>
                                <input id="current_password" name="current_password" type="password" required
                                    autocomplete="current-password"
                                    class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <input id="password" name="password" type="password" required autocomplete="new-password"
                                aria-describedby="passwordHelp"
                                class="form-control @error('password') is-invalid @enderror">
                            <div id="passwordHelp" class="form-text">Mínimo 8 caracteres.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Repite la nueva contraseña</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                autocomplete="new-password" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-outline-success">
                            {{ $tienePassword ? 'Cambiar contraseña' : 'Guardar contraseña' }}
                        </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
