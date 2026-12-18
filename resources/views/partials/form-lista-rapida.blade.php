{{--
    formulario rapido para crear una lista: nombre + Intro. Se usa en el panel (dashboard).
    cuando falla la validacion, el error se pinta aqui debajo (gracias a _origen = rapida).
--}}
{{-- true solo si el error de 'nombre' viene de ESTE formulario y no de la ventana "Nueva lista" --}}
@php $errorRapida = $errors->has('nombre') && old('_origen') === 'rapida'; 
@endphp

<form method="POST" action="{{ route('lista.store') }}" class="card shadow-sm border-0">
    @csrf
    <input type="hidden" name="_origen" value="rapida">

    <div class="card-body">
        <label for="nombre-rapida" class="form-label fw-semibold">Crear una lista nueva</label>

        {{-- has-validation: hace que el mensaje de error encaje bien dentro del input-group --}}
        <div class="input-group has-validation">
            <input id="nombre-rapida" name="nombre" type="text" maxlength="40" required autocomplete="off"
                placeholder="Ej.: Compra semanal" aria-describedby="ayuda-rapida"
                value="{{ $errorRapida ? old('nombre') : '' }}"
                class="form-control @if ($errorRapida) is-invalid @endif">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Crear lista
            </button>
            @if ($errorRapida)
                <div class="invalid-feedback">{{ $errors->first('nombre') }}</div>
            @endif
        </div>

        <div id="ayuda-rapida" class="form-text">Escribe un nombre y pulsa Intro. Después podrás añadir productos y
            compartirla.</div>
    </div>
</form>
