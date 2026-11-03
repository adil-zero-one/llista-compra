@extends('layouts.master')

@section('titulo', 'Listas compartidas')

@section('content')

    <br>

    <h3>Listas compartidas conmigo</h3>

    @if ($arrayListas->isEmpty())
        <div class="alert alert-info">
            No tienes ninguna lista compartida.
        </div>
    @else

        <table class="table table-primary table-striped border-light shadow border-0">

            <thead class="text-center border border-black">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Propietario</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>

            <tbody class="table-group-divider">

                @foreach ($arrayListas as $lista)
                    <tr>
                        <td>{{ $lista->id }}</td>

                        <td>{{ $lista->nombre }}</td>

                        <td>{{ $lista->user->name }}</td>

                        <td class="text-center">
                            <a href="{{ route('lista.show', $lista->id) }}" class="btn btn-primary">
                                Visualizar
                            </a>
                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>

        <div class="d-flex justify-content-center paginacion-listas">
            {{ $arrayListas->links() }}
        </div>

    @endif

@endsection
