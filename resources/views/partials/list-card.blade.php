{{--
    una tarjeta por cada lista. la usan el panel (dashboard) y la pagina "Mis listas" (lista/index).

    variables que recibe con @include(..., [...]):
      $lista      : un App\Models\Lista con `productos_count` y `completados_count` (withCount en el controlador)
      $compartida : true si la lista es de otra persona
                  (entonces $lista->user es el propietario y el permiso 'ver'/'editar' viene del pivote)
      $acciones   : (opcional, por defecto false) true = muestra los botones Compartir / Renombrar / Eliminar
--}}
@php
    $acciones = $acciones ?? false;

    // (int) por si la base de datos devolviera los numeros como texto
    $total = (int) $lista->productos_count;
    $hechos = (int) $lista->completados_count;
    $porcentaje = $total > 0 ? round($hechos / $total * 100) : 0;

    // permiso del usuario en una lista compartida:
    //  - en el panel llega en $lista->pivot (viene de la relacion listasCompartidas)
    //  - en "Mis listas" lo cargamos con ->with('usuariosCompartidos' => ...) filtrado a mi usuario
    $permiso = null;
    if ($compartida) {
        $permiso = $lista->pivot->permiso
            ?? optional(optional($lista->usuariosCompartidos->first())->pivot)->permiso
            ?? 'ver';
    }
@endphp

<div class="col">
    <article class="card lista-card h-100 shadow-sm border-0 position-relative">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <h3 class="h5 card-title mb-0">
                    {{-- stretched-link: TODA la tarjeta es clicable, no solo el titulo --}}
                    <a href="{{ route('lista.show', $lista->id) }}" class="stretched-link text-decoration-none text-body">
                        {{ $lista->nombre }}
                    </a>
                </h3>

                @if ($compartida)
                    <span class="badge text-bg-info flex-shrink-0">
                        {{ $permiso === 'editar' ? 'Puedes editar' : 'Solo lectura' }}
                    </span>
                @else
                    <span class="badge text-bg-success flex-shrink-0">Mía</span>
                @endif
            </div>

            <p class="small text-body-secondary mb-3">
                @if ($compartida)
                    <i class="bi bi-person me-1" aria-hidden="true"></i>De {{ $lista->user->name }}
                @else
                    {{ $total }} {{ $total === 1 ? 'producto' : 'productos' }}
                @endif
            </p>

            {{-- barra de progreso: productos completados / total --}}
            <div class="progress" role="progressbar" aria-label="Productos completados de {{ $lista->nombre }}"
                aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100" style="height: 6px;">
                <div class="progress-bar bg-success" style="width: {{ $porcentaje }}%"></div>
            </div>
            <p class="small text-body-secondary mt-2 mb-0">
                @if ($total === 0)
                    Lista vacía
                @else
                    {{ $hechos }} de {{ $total }} completados
                @endif
            </p>
        </div>

        {{-- acciones del propietario. position-relative + z-index por encima del stretched-link, si no no se pueden pulsar --}}
        @if ($acciones && ! $compartida)
            <div class="card-footer bg-transparent border-0 pt-0 d-flex gap-1 justify-content-end position-relative"
                style="z-index: 2;">
                <a href="{{ route('lista.compartir.form', $lista->id) }}" class="btn btn-sm btn-outline-secondary"
                    aria-label="Compartir la lista {{ $lista->nombre }}" title="Compartir">
                    <i class="bi bi-people" aria-hidden="true"></i>
                </a>
                <a href="{{ route('lista.edit', $lista->id) }}" class="btn btn-sm btn-outline-secondary"
                    aria-label="Renombrar la lista {{ $lista->nombre }}" title="Renombrar">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                </a>
                <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar"
                    aria-label="Eliminar la lista {{ $lista->nombre }}"
                    data-bs-toggle="modal" data-bs-target="#modalConfirmar"
                    data-confirmar-action="{{ route('lista.destroy', $lista->id) }}"
                    data-confirmar-titulo="Eliminar lista"
                    data-confirmar-mensaje="¿Seguro que quieres eliminar «{{ $lista->nombre }}» y todos sus productos? Esta acción no se puede deshacer."
                    data-confirmar-boton="Eliminar">
                    <i class="bi bi-trash" aria-hidden="true"></i>
                </button>
            </div>
        @endif
    </article>
</div>
