{{--
    una tarjeta por cada lista. dashboard.blade.php la usa para las dos secciones.

    variables que recibe con @include(..., [...]):
      $lista      : un App\Models\Lista que trae `productos_count` y `completados_count`
                    (los calcula DashboardController con withCount)
      $compartida : true si la lista es de otra persona
                    (en ese caso $lista->pivot->permiso vale 'ver' o 'editar'
                     y $lista->user es el dueño)
--}}
@php
    // (int) por si la base de datos devolviera los numeros como texto
    $total = (int) $lista->productos_count;
    $hechos = (int) $lista->completados_count;
    $porcentaje = $total > 0 ? round($hechos / $total * 100) : 0;
@endphp

<div class="col">
    <div class="card h-100 shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <h3 class="h5 card-title mb-0">
                    {{-- stretched-link hace que TODA la tarjeta sea clicable, no solo el titulo --}}
                    <a href="{{ route('lista.show', $lista->id) }}" class="stretched-link text-decoration-none text-body">
                        {{ $lista->nombre }}
                    </a>
                </h3>

                @if ($compartida)
                    <span class="badge text-bg-info flex-shrink-0">
                        {{ $lista->pivot->permiso === 'editar' ? 'Puedes editar' : 'Solo lectura' }}
                    </span>
                @else
                    <span class="badge text-bg-success flex-shrink-0">Mía</span>
                @endif
            </div>

            <p class="small text-muted mb-3">
                @if ($compartida)
                    De {{ $lista->user->name }}
                @else
                    {{ $total }} {{ $total === 1 ? 'producto' : 'productos' }}
                @endif
            </p>

            {{-- barra de progreso: productos completados / total --}}
            <div class="progress" role="progressbar" aria-label="Productos completados"
                 aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100" style="height: 6px;">
                <div class="progress-bar bg-success" style="width: {{ $porcentaje }}%"></div>
            </div>
            <p class="small text-muted mt-2 mb-0">
                @if ($total === 0)
                    Lista vacía
                @else
                    {{ $hechos }} de {{ $total }} completados
                @endif
            </p>

        </div>
    </div>
</div>
