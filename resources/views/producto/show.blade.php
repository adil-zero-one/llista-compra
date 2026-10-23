@extends('layouts.master')

@section('titulo', 'Producto')

@section('content')

    <div class="container mt-4 bg-warning-subtle">
        <div class="row justify-content-center">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h3><b>{{ $producto->categoria->nombre }}</b> : #{{ $producto->id }} -  {{ $producto->nombre }}</h3>
                    <hr>
                    <a class="btn btn-primary" href="{{ route('producto.index') }}">Volver</a>

                </div>
            </div>
        </div>
    </div>
@endsection
