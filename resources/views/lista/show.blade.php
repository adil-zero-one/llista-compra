@extends('layouts.master')

@section('titulo', $lista->nombre . ' - Lista de la compra')

{{--
    variables que manda ListaController@show:
      $lista          : la lista
      $items          : productos de la lista (paginados, ya filtrados por estado). $producto->pivot->cantidad / ->completado
      $total / $completados : numeros para la barra de progreso y las pestañas
      $estado         : 'todos' | 'pendientes' | 'completados'
      $disponibles    : productos que aun NO estan en la lista, agrupados por categoria (para el desplegable de añadir)
      $esPropietario  : true si la lista es mia
      $permiso        : 'ver' | 'editar' (null si soy el propietario)
      $puedeEditar    : true si soy propietario o tengo permiso 'editar'
      $numCompartidos : a cuantas personas he compartido la lista
--}}
@section('content')

    {{-- migas de pan: dicen donde estas y permiten volver --}}
    <nav aria-label="Ruta de navegación">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('lista.index') }}" class="link-success">Mis listas</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $lista->nombre }}</li>
        </ol>
    </nav>

    {{-- ============ CABECERA ============ --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-3">

                <div>
                    <h1 class="h3 mb-2">{{ $lista->nombre }}</h1>

                    <p class="mb-0">
                        @if ($esPropietario)
                            <span class="badge text-bg-success">Mía</span>
                            <span class="text-body-secondary small ms-1">
                                @if ($numCompartidos > 0)
                                    Compartida con {{ $numCompartidos }} {{ $numCompartidos === 1 ? 'persona' : 'personas' }}
                                @else
                                    No la has compartido con nadie
                                @endif
                            </span>
                        @else
                            <span class="badge text-bg-info">{{ $permiso === 'editar' ? 'Puedes editar' : 'Solo lectura' }}</span>
                            <span class="text-body-secondary small ms-1">De {{ $lista->user->name }}</span>
                        @endif
                    </p>
                </div>

                {{-- acciones de la lista: solo el propietario --}}
                @if ($esPropietario)
                    <div class="d-flex flex-wrap gap-2 align-self-start">
                        <a href="{{ route('lista.compartir.form', $lista->id) }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-people me-1" aria-hidden="true"></i>Compartir
                        </a>
                        <a href="{{ route('lista.compartidos', $lista->id) }}" class="btn btn-outline-secondary btn-sm">
                            Quién tiene acceso
                        </a>
                        <a href="{{ route('lista.edit', $lista->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Renombrar
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalConfirmar"
                            data-confirmar-action="{{ route('lista.destroy', $lista->id) }}"
                            data-confirmar-titulo="Eliminar lista"
                            data-confirmar-mensaje="¿Seguro que quieres eliminar «{{ $lista->nombre }}» y todos sus productos? Esta acción no se puede deshacer."
                            data-confirmar-boton="Eliminar">
                            <i class="bi bi-trash me-1" aria-hidden="true"></i>Eliminar
                        </button>
                    </div>
                @endif
            </div>

            {{-- progreso --}}
            {{-- porcentaje completado; si la lista esta vacia ponemos 0 para no dividir entre cero --}}
            @php $porcentaje = $total > 0 ? round($completados / $total * 100) : 0; @endphp
            <div class="mt-4">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-medium">Progreso</span>
                    <span class="text-body-secondary">
                        @if ($total === 0)
                            Lista vacía
                        @else
                            {{ $completados }} de {{ $total }} completados
                        @endif
                    </span>
                </div>
                <div class="progress" role="progressbar" aria-label="Productos completados"
                    aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                    <div class="progress-bar bg-success" style="width: {{ $porcentaje }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ AÑADIR PRODUCTO ============ --}}
    @if ($puedeEditar)
        <form method="POST" action="{{ route('lista.addProducto', $lista->id) }}" class="card shadow-sm border-0 mb-4">
            @csrf
            <div class="card-body">
                <h2 class="h5 mb-3">Añadir un producto</h2>

                @if ($disponibles->isEmpty())
                    <p class="text-body-secondary mb-0">Ya has añadido todos los productos del catálogo.</p>
                @else
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md">
                            <label for="producto_id" class="form-label">Producto</label>
                            {{-- optgroup = los productos salen agrupados por categoria dentro del desplegable --}}
                            <select id="producto_id" name="producto_id" class="form-select" required>
                                <option value="" selected disabled>Elige un producto…</option>
                                @foreach ($disponibles as $categoria => $productos)
                                    <optgroup label="{{ $categoria }}">
                                        @foreach ($productos as $producto)
                                            <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <label for="cantidad" class="form-label">Cantidad</label>
                            <input id="cantidad" name="cantidad" type="number" min="1" value="1" required class="form-control">
                        </div>

                        <div class="col-6 col-md-auto">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Añadir
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    @else
        <div class="alert alert-info d-flex gap-2" role="note">
            <i class="bi bi-eye" aria-hidden="true"></i>
            <div>Tienes acceso de solo lectura: puedes ver esta lista pero no modificarla.</div>
        </div>
    @endif

    {{-- ============ PRODUCTOS ============ --}}
    <section aria-labelledby="titulo-productos">
        <h2 class="h5 mb-3" id="titulo-productos">Productos</h2>

        @php
            $pestanas = [
                'todos' => ['Todos', $total],
                'pendientes' => ['Pendientes', $total - $completados],
                'completados' => ['Completados', $completados],
            ];
        @endphp

        <nav aria-label="Filtrar productos por estado">
            <ul class="nav nav-pills mb-3 gap-1">
                {{-- $datos[0] = texto de la pestaña, $datos[1] = cuantos productos tiene --}}
                @foreach ($pestanas as $clave => $datos)
                    <li class="nav-item">
                        <a class="nav-link {{ $estado === $clave ? 'active' : '' }}"
                            href="{{ route('lista.show', ['id' => $lista->id, 'estado' => $clave]) }}"
                            @if ($estado === $clave) aria-current="page" @endif>
                            {{ $datos[0] }}
                            <span class="badge {{ $estado === $clave ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $datos[1] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        @if ($items->isEmpty())
            <div class="vacio text-center p-4">
                @if ($total === 0)
                    <i class="bi bi-basket fs-1 text-success" aria-hidden="true"></i>
                    <p class="fw-medium mb-1">Esta lista está vacía</p>
                    <p class="text-body-secondary mb-0">
                        {{ $puedeEditar ? 'Elige un producto en el desplegable de arriba para empezar.' : 'Todavía no tiene productos.' }}
                    </p>
                @else
                    <p class="fw-medium mb-0">No hay productos {{ $estado === 'pendientes' ? 'pendientes' : 'completados' }}</p>
                @endif
            </div>
        @else
            <ul class="list-group shadow-sm">
                @foreach ($items as $producto)
                    @php $hecho = (bool) $producto->pivot->completado; @endphp

                    <li class="list-group-item d-flex align-items-center gap-3 py-3 {{ $hecho ? 'item-hecho' : '' }}">

                        {{-- marcar como completado / pendiente (sin recargar menus: un PATCH y vuelve aqui) --}}
                        @if ($puedeEditar)
                            <form method="POST" action="{{ route('lista.producto.toggle', [$lista->id, $producto->id]) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="btn btn-link btn-check-item p-0 {{ $hecho ? 'text-success' : 'text-secondary' }}"
                                    aria-label="Marcar «{{ $producto->nombre }}» como {{ $hecho ? 'pendiente' : 'completado' }}">
                                    <i class="bi {{ $hecho ? 'bi-check-circle-fill' : 'bi-circle' }}" aria-hidden="true"></i>
                                </button>
                            </form>
                        @else
                            <span class="btn-check-item {{ $hecho ? 'text-success' : 'text-secondary' }}">
                                <i class="bi {{ $hecho ? 'bi-check-circle-fill' : 'bi-circle' }}" aria-hidden="true"></i>
                            </span>
                        @endif

                        <div class="flex-grow-1">
                            <div class="item-nombre fw-medium">
                                {{ $producto->nombre }}
                                {{-- el tachado no lo anuncia un lector de pantalla: lo decimos con texto oculto --}}
                                @if ($hecho)<span class="visually-hidden">(completado)</span>@endif
                            </div>
                            <div class="small text-body-secondary">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</div>
                        </div>

                        <span class="badge text-bg-light border fs-6" title="Cantidad">
                            <span class="visually-hidden">Cantidad:</span>× {{ $producto->pivot->cantidad }}
                        </span>

                        @if ($puedeEditar)
                            <div class="d-flex gap-1">
                                {{-- quitar UNA unidad (solo si hay mas de una) --}}
                                @if ($producto->pivot->cantidad > 1)
                                    <form method="POST" action="{{ route('lista.removeProducto', [$lista->id, $producto->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="cantidad" value="1">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            aria-label="Quitar una unidad de {{ $producto->nombre }}" title="Quitar una unidad">
                                            <i class="bi bi-dash-lg" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- quitar el producto entero (cantidad = todas las unidades que hay) --}}
                                <form method="POST" action="{{ route('lista.removeProducto', [$lista->id, $producto->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="cantidad" value="{{ $producto->pivot->cantidad }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Quitar {{ $producto->nombre }} de la lista" title="Quitar de la lista">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="d-flex justify-content-center mt-4">
                {{ $items->links() }}
            </div>
        @endif
    </section>

@endsection
