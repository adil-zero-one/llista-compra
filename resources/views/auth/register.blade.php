@extends('layouts.app')

@section('title', 'Crea un compte')

@section('content')
<div class="flex min-h-screen items-center justify-center px-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-6 text-center">
            <div class="text-4xl">🛒</div>
            <h1 class="mt-2 text-2xl font-bold">Crea un compte</h1>
        </div>

        @include('auth.partials.google-button')

        <div class="my-6 flex items-center gap-3 text-xs uppercase text-slate-400">
            <span class="h-px flex-1 bg-slate-200"></span> o <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1 block text-sm font-medium">Nom</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Correu electrònic</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Contrasenya (mínim 8 caràcters)</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                {{-- el nombre "password_confirmation" es el que busca la regla `confirmed` --}}
                <label for="password_confirmation" class="mb-1 block text-sm font-medium">Repeteix la contrasenya</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white transition hover:bg-emerald-700">
                Crea el compte
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Ja tens compte?
            <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline">Inicia la sessió</a>
        </p>
    </div>
</div>
@endsection
