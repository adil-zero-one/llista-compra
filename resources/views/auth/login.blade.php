{{-- @extends = "usa layouts/app.blade.php como esqueleto de la pagina" --}}
@extends('layouts.app')

@section('title', 'Inicia la sessió')

@section('content')
<div class="flex min-h-screen items-center justify-center px-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-6 text-center">
            <div class="text-4xl">🛒</div>
            <h1 class="mt-2 text-2xl font-bold">Llista de la compra</h1>
            <p class="text-sm text-slate-500">Inicia la sessió per veure les teves llistes</p>
        </div>

        {{-- metodo de login 1: google --}}
        @include('auth.partials.google-button')

        <div class="my-6 flex items-center gap-3 text-xs uppercase text-slate-400">
            <span class="h-px flex-1 bg-slate-200"></span> o <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        {{-- metodo de login 2: email + password --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            {{-- @csrf agrega un token oculto. sin el, laravel responde "419 Page Expired". --}}
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Correu electrònic</label>
                {{-- old('email') vuelve a rellenar el campo si la validacion falla --}}
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                {{-- @error muestra el mensaje de validacion de ese campo (si hay) --}}
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Contrasenya</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300"> Recorda'm
            </label>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white transition hover:bg-emerald-700">
                Inicia la sessió
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Encara no tens compte?
            <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:underline">Registra't</a>
        </p>
    </div>
</div>
@endsection
