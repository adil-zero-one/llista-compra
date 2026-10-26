@extends('layouts.master')

@section('titulo', 'Listas')

@section('content')

    <br>

    <div class="d-flex justify-content-center">
        {{ $arrayListas->links() }}
    </div>

    <table class="table table-primary table-striped border-light shadow border-0">

        <thead class="text-center border border-black">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nombre</th>
                <th colspan="3">Acciones</th>
            </tr>
        </thead>

        <tbody class="table-group-divider">

            @foreach ($arrayListas as $lista)
                <tr>
                    <td>{{ $lista['id'] }}</td>
                    <td>{{ $lista['nombre'] }}</td>
                    <td>
                        <form action="{{ route('lista.show', ['id' => $lista['id']]) }}" method="GET">
                            <button class="btn btn-primary" type="submit">
                                Visualizar
                            </button>
                        </form>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('lista.edit', $lista->id) }}" class="btn btn-warning">
                            Modificar
                        </a>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('lista.destroy', $lista->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>

    </table>

    <div class="d-flex justify-content-center">
        {{ $arrayListas->links() }}
    </div>

@endsection
