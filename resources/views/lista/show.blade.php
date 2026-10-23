@extends('layouts.master')

@section('titulo', 'Mostrar lista')

@section('content')

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h5>#{{ $lista->id }} - {{ $lista->nombre }}</h5>
                    <br>

                    <a class="btn btn-secondary" href="{{ route('lista.index') }}">Volver</a>
                    <a class="btn btn-warning" href="{{ route('lista.edit', $lista->id) }}">Modificar</a>

                    <form action="{{ route('lista.destroy', $lista->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Eliminar</button>
                    </form>

                    <hr>
                    <h5>Productos</h5>

                    @if ($lista->productos->isEmpty())
                        <p>No hay productos en esta lista</p>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Categoria</th>
                                    <th>Completado</th>
                                    <th>Nombre</th>
                                    <th>Cantidad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lista->productos as $producto)
                                    <tr>
                                        <td>
                                            {{ $categoria->nombre }}
                                        </td>
                                        <td>
                                            <form action="{{ route('lista.producto.toggle', [$lista->id, $producto->id]) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <input type="checkbox" class="form-check-input"
                                                    aria-label="Marcar {{ $producto->nombre }} como completado"
                                                    onchange="this.form.submit()"
                                                    @if ($producto->pivot->completado) checked @endif>
                                            </form>
                                        </td>
                                        <td>
                                            <span
                                                @if ($producto->pivot->completado) class="text-decoration-line-through text-muted" @endif>
                                                {{ $producto->nombre }}
                                            </span>
                                        </td>
                                        <td>{{ $producto->pivot->cantidad }}</td>
                                        <td>
                                            <form action="{{ route('lista.removeProducto', [$lista->id, $producto->id]) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Quitar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <hr>
                    <h5>Añadir producto</h5>

                    <form action="{{ route('lista.addProducto', $lista->id) }}" method="POST"
                        class="row g-2 justify-content-center">
                        @csrf

                        <div class="col-auto">
                            <select name="producto_id" class="form-control" required>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-auto">
                            <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" required
                                min="1">
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="btn btn-success">Añadir</button>
                        </div>
                    </form>

                    <hr>
                    <h5>Eliminar producto de la lista</h5>

                    @if ($lista->productos->isEmpty())
                        <p>No hay productos que eliminar</p>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Cantidad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lista->productos as $producto)
                                    <tr>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->pivot->cantidad }}</td>
                                        <td>
                                            <form action="{{ route('lista.removeProducto', [$lista->id, $producto->id]) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Quitar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div>
        </div>
    </div>

@endsection
