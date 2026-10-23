@extends('layouts.master')

@section('titulo', 'Productos')

@section('content')

    <br>

    <div class="d-flex justify-content-center">
        {{ $arrayProductos->links() }}
    </div>

    <table class="table table-primary table-striped border-light shadow border-0">

        <thead class="text-center border border-black">
            <tr>
                <th scope="col">Nombre de categoria</th>
                <th scope="col">#</th>
                <th scope="col">Nombre de producto</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>


        <tbody class="text-center table-group-divider">
            @foreach ($arrayCategorias as $categoria)
                @foreach ($arrayProductos as $producto)
                    @if ($producto['categoria_id'] == $categoria['id'])
                        <tr>
                            <td>{{ $categoria['nombre'] }}</td>
                            <td>{{ $producto['id'] }}</td>
                            <td>{{ $producto['nombre'] }}</td>
                            <td>
                                <form action="{{ route('producto.show', ['id' => $producto['id']]) }}" method="GET">
                                    <button class="btn btn-primary" type="submit">
                                        Visualizar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            @endforeach
        </tbody>

    </table>
    <div class="d-flex justify-content-center">
        {{ $arrayProductos->links() }}
    </div>



@endsection
