@extends('layouts.master')

@section('titulo', 'Quién tiene acceso - Lista de la compra')

{{--
    variables que manda ListaController@gestionarCompartidos:
      $lista    : la lista
      $usuarios : usuarios con acceso (paginados). $usuario->pivot->permiso = 'ver' | 'editar'
--}}
@section('content')

    <nav aria-label="Ruta de navegación">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('lista.index') }}" class="link-success">Mis listas</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lista.show', $lista->id) }}" class="link-success">{{ $lista->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Quién tiene acceso</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Quién tiene acceso a «{{ $lista->nombre }}»</h1>
        <a href="{{ route('lista.compartir.form', $lista->id) }}" class="btn btn-success">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Compartir con alguien
        </a>
    </div>

    @if ($usuarios->isEmpty())

        <div class="vacio text-center p-5">
            <i class="bi bi-people fs-1 text-success" aria-hidden="true"></i>
            <p class="fw-medium mb-1">Esta lista todavía no está compartida con nadie</p>
            <p class="text-body-secondary mb-0">Solo la ves tú.</p>
        </div>

    @else

        <ul class="list-group shadow-sm">
            @foreach ($usuarios as $usuario)
                <li class="list-group-item p-3">
                    <div class="row g-3 align-items-center">

                        <div class="col-12 col-md-5 d-flex align-items-center gap-3">
                            @include('partials.avatar', ['user' => $usuario, 'size' => 44])
                            <div class="text-break">
                                <div class="fw-semibold">{{ $usuario->name }}</div>
                                <div class="small text-body-secondary">{{ $usuario->email }}</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-7">
                            <div class="d-flex flex-wrap gap-2 justify-content-md-end">

                                {{-- cambiar el permiso --}}
                                {{-- la ruta necesita dos datos: que lista y a que usuario le cambiamos el permiso --}}
                                <form action="{{ route('lista.compartidos.actualizar', [$lista->id, $usuario->id]) }}"
                                    method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')

                                    <label for="permiso-{{ $usuario->id }}" class="visually-hidden">Permiso de {{ $usuario->name }}</label>
                                    <select id="permiso-{{ $usuario->id }}" name="permiso" class="form-select">
                                        <option value="ver" @selected($usuario->pivot->permiso === 'ver')>Solo ver</option>
                                        <option value="editar" @selected($usuario->pivot->permiso === 'editar')>Ver y editar</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline-success">Guardar</button>
                                </form>

                                {{-- retirar el acceso (pide confirmacion en la ventana compartida) --}}
                                <button type="button" class="btn btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#modalConfirmar"
                                    data-confirmar-action="{{ route('lista.compartidos.eliminar', [$lista->id, $usuario->id]) }}"
                                    data-confirmar-titulo="Retirar acceso"
                                    data-confirmar-mensaje="¿Quieres que {{ $usuario->name }} deje de tener acceso a «{{ $lista->nombre }}»?"
                                    data-confirmar-boton="Retirar acceso">
                                    <i class="bi bi-person-dash me-1" aria-hidden="true"></i>Retirar acceso
                                </button>
                            </div>
                        </div>

                    </div>
                </li>
            @endforeach
        </ul>

        <div class="d-flex justify-content-center mt-4">
            {{ $usuarios->links() }}
        </div>

    @endif

@endsection
