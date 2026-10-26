{{--
    una tarjeta por cada lista. dashboard.blade.php la usa dos veces.

    variables que recibe con @include(..., [...]):
      $list   : un ShoppingList (con `products_count`, y con `owner` si es compartida)
      $shared : true si la lista es de otra persona
--}}
@php
    // si tu companero define una ruta llamada "lists.show", la tarjeta pasa a ser un enlace.
    // Route::has() comprueba que la ruta exista, asi no peta nada antes de que la agregue.
    $url = Route::has('lists.show') ? route('lists.show', $list) : null;
    $classes = 'block rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md';
@endphp

{{-- abrimos un <a> si hay url, y si no un <div> normal --}}
@if ($url)
    <a href="{{ $url }}" class="{{ $classes }}">
@else
    <div class="{{ $classes }}">
@endif

    <div class="flex items-start justify-between gap-2">
        <h3 class="font-semibold">{{ $list->name }}</h3>

        @if ($shared)
            <span class="rounded-full bg-sky-100 px-2 py-0.5 text-xs font-medium text-sky-700">Compartida</span>
        @else
            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">Meva</span>
        @endif
    </div>

    <p class="mt-1 text-sm text-slate-500">
        {{ $list->products_count }} {{ $list->products_count === 1 ? 'producte' : 'productes' }}
        @if ($shared && $list->owner)
            · de {{ $list->owner->name }}
        @endif
    </p>

@if ($url)
    </a>
@else
    </div>
@endif
