@extends('layouts.master')

@section('titulo', 'Crear lista')

@section('content')
    <div class="row">
        <div class="offset-md-3 col-md-6">
            <div class="card shadow border-0">
                <div class="card-header text-center bg-primary-subtle">
                    Añadir lista
                </div>

                <div class="card-body p-2">
                    <form action="{{ route('lista.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nom">Nombre</label>
                            <input type="text" name="nombre" id="nombre"
                                class="form-control @error('nombre') is-invalid @enderror" required>
                            @error('nombre')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary" style="padding:8px 100px;margin-top:25px;">
                                Añadir lista
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
