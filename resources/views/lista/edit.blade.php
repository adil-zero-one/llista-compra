@extends('layouts.master')

@section('titulo', 'Editar lista')

@section('content')
    <div class="row">
        <div class="offset-md-3 col-md-6">
            <div class="card shadow border-0">
                <div class="card-header text-center bg-warning-subtle">
                    Editar lista
                </div>

                <div class="card-body p-2">
                    <form action="{{ route('lista.update', $lista->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nom">Nombre</label>
                            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $lista->nombre) }}"
                                class="form-control @error('nombre') is-invalid @enderror" required>
                            @error('nombre')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group text-center mt-3">
                            <button type="submit" class="btn btn-warning">
                                Actualizar lista
                            </button>

                            <a href="{{ route('lista.index') }}" class="btn btn-secondary">
                                Cancelar
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
