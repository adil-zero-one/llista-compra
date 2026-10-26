@extends('layouts.app')

@section('title', 'Les meves llistes')

@section('content')

{{-- ============================ BARRA SUPERIOR ============================ --}}
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3">
        <div class="flex items-center gap-2 font-bold">
            <span class="text-2xl">🛒</span> Llista de la compra
        </div>

        <div class="flex items-center gap-3">
            {{-- los usuarios de google tienen avatar; los de email/password ven una inicial --}}
            @if (auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="" referrerpolicy="no-referrer"
                     class="h-9 w-9 rounded-full object-cover">
            @else
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 font-semibold text-emerald-700">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif

            <span class="hidden text-sm sm:block">{{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-100">
                    Tanca la sessió
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-4xl px-4 py-8">

    <h1 class="text-2xl font-bold">Hola, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} 👋</h1>
    <p class="mb-8 text-slate-500">Aquestes són les llistes a les quals tens accés.</p>

    {{-- solo se ve mientras no existan las tablas de las listas (mira DashboardController) --}}
    @unless ($listsReady)
        <div class="mb-8 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-800">
            Les taules de llistes encara no existeixen. Quan es fusioni la branca del teu company,
            les llistes apareixeran aquí.
        </div>
    @endunless

    {{-- ====================== LISTAS QUE HE CREADO YO ====================== --}}
    <section class="mb-10">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-lg font-semibold">Les meves llistes</h2>

            {{-- Route::has() evita un error si tu companero aun no ha definido esta ruta --}}
            @if (Route::has('lists.create'))
                <a href="{{ route('lists.create') }}"
                   class="rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    + Nova llista
                </a>
            @endif
        </div>

        {{-- @forelse = foreach + un bloque @empty cuando la coleccion no tiene elementos --}}
        <div class="grid gap-3 sm:grid-cols-2">
            @forelse ($ownedLists as $list)
                @include('partials.list-card', ['list' => $list, 'shared' => false])
            @empty
                <p class="col-span-full rounded-lg border border-dashed border-slate-300 p-6 text-center text-slate-400">
                    Encara no has creat cap llista.
                </p>
            @endforelse
        </div>
    </section>

    {{-- ====================== LISTAS COMPARTIDAS CONMIGO ====================== --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold">Compartides amb mi</h2>

        <div class="grid gap-3 sm:grid-cols-2">
            @forelse ($sharedLists as $list)
                @include('partials.list-card', ['list' => $list, 'shared' => true])
            @empty
                <p class="col-span-full rounded-lg border border-dashed border-slate-300 p-6 text-center text-slate-400">
                    Ningú no t'ha compartit cap llista encara.
                </p>
            @endforelse
        </div>
    </section>

</main>
@endsection
