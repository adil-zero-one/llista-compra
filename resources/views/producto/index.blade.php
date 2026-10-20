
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
            <th scope="col">#</th>
            <th scope="col">Nombre</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>

    <tbody class="table-group-divider">

        @foreach ($arrayProductos as $producto)
            <tr>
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
        @endforeach

    </tbody>

</table>

<div class="d-flex justify-content-center">
    {{ $arrayProductos->links() }}
</div>

@endsection
