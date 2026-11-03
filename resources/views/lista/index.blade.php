@extends('layouts.master')

@section('titulo', 'Listas')

@section('content')

    <br>

    <table class="table table-primary table-striped border-light shadow border-0">

        <thead class="text-center border border-black">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nombre</th>
                <th scope="col">Tipo</th>
                <th colspan="3">Acciones</th>
            </tr>
        </thead>

        <tbody class="table-group-divider">

            @foreach ($arrayListas as $lista)
                <tr>
                    <td>{{ $lista->id }}</td>

                    <td>{{ $lista->nombre }}</td>

                    <td>
                        @if ($lista->user_id == Auth::id())
                            <span class="badge bg-primary">Mi lista</span>
                        @else
                            <span class="badge bg-info">Compartida</span>

                            <p class="text-muted mb-0">
                                Propietario: {{ $lista->user->name }}
                            </p>
                        @endif
                    </td>

                    <td class="text-center">
                        <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-primary">
                            Visualizar
                        </a>
                    </td>

                    @if ($lista->user_id == Auth::id())
                        <td class="text-center">
                            <a href="{{ route('lista.edit', $lista->id) }}" class="btn btn-warning">
                                Modificar
                            </a>
                        </td>

                        <td class="text-center">
                            <form action="{{ route('lista.destroy', $lista->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" type="submit">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    @else
                        <td></td>
                        <td></td>
                    @endif

                </tr>
            @endforeach

        </tbody>

    </table>

    <div class="d-flex justify-content-center paginacion-listas">
        {{ $arrayListas->links() }}
    </div>

@endsection