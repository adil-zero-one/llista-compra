{{--
    foto de perfil redonda. se usa en el navbar y en la pagina de perfil:
        @include('partials.avatar', ['user' => auth()->user(), 'size' => 32])

    - los usuarios de google tienen avatar (una url) -> mostramos esa foto
    - los de email + contraseña no -> un circulo verde con su inicial
    $size = tamaño en pixeles (si no se pasa, 40)
--}}
@php $size = $size ?? 40; @endphp

@if ($user->avatar)
    {{-- referrerpolicy="no-referrer": sin esto google a veces bloquea la imagen (error 403) --}}
    <img src="{{ $user->avatar }}" alt="" referrerpolicy="no-referrer"
         class="rounded-circle object-fit-cover flex-shrink-0"
         style="width: {{ $size }}px; height: {{ $size }}px;">
@else
    {{-- mb_substr / mb_strtoupper (con "mb") funcionan bien con acentos y caracteres especiales --}}
    <span class="rounded-circle bg-success-subtle text-success-emphasis fw-semibold d-inline-flex align-items-center justify-content-center flex-shrink-0"
          style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ round($size * 0.42) }}px;">
        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
    </span>
@endif
