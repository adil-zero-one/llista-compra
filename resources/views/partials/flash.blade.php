{{--
    avisos de TODA la web (los incluye layouts/master.blade.php, asi que las paginas ya no tienen que
    pintar sus propios mensajes).

    - session('success') / session('error'): los manda el controlador con ->with('success', '...')
    - $errors: errores de validacion. Se muestran aqui arriba como resumen, EXCEPTO:
        * en las paginas que ya los pintan debajo de cada campo (declaran @section('errores_inline', '1'))
        * en los formularios rapidos / ventana "Nueva lista" (llevan un campo oculto _origen)

    role="status" = el lector de pantalla lo lee en voz baja; role="alert" = lo lee enseguida (errores)
--}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-start gap-2" role="status">
        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
        <div class="flex-grow-1">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
        <div class="flex-grow-1">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button>
    </div>
@endif

{{-- si la pagina ha declarado 'errores_inline' no hacemos nada aqui; si no (@else), pintamos el resumen --}}
@hasSection('errores_inline')
@else
    @if ($errors->any() && ! old('_origen'))
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>No se ha podido completar la acción:</p>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endif
