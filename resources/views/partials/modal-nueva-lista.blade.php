{{--
    ventana "Nueva lista": se abre desde el boton verde del menu, en CUALQUIER pagina.
    pide solo el nombre y, al crearla, te lleva directamente a la lista para añadir productos.

    _origen = campo oculto para saber que el error de validacion viene de ESTA ventana:
    asi el JavaScript (master) la vuelve a abrir mostrando el error (data-abrir="1").
--}}
@php $errorModal = $errors->has('nombre') && old('_origen') === 'modal'; @endphp

<div class="modal fade" id="modalNuevaLista" tabindex="-1" aria-labelledby="modalNuevaListaTitulo" aria-hidden="true"
    data-abrir="{{ $errorModal ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('lista.store') }}">
                @csrf
                <input type="hidden" name="_origen" value="modal">

                <div class="modal-header">
                    <h2 class="modal-title h5" id="modalNuevaListaTitulo">Nueva lista</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <label for="nombre-modal" class="form-label">Nombre de la lista</label>
                    <input id="nombre-modal" name="nombre" type="text" maxlength="40" required autocomplete="off"
                        placeholder="Ej.: Compra semanal" aria-describedby="ayuda-nombre-modal"
                        value="{{ $errorModal ? old('nombre') : '' }}"
                        class="form-control @if ($errorModal) is-invalid @endif">
                    @if ($errorModal)
                        <div class="invalid-feedback">{{ $errors->first('nombre') }}</div>
                    @endif
                    <div id="ayuda-nombre-modal" class="form-text">Máximo 40 caracteres. Después podrás añadir productos y compartirla.</div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Crear lista</button>
                </div>
            </form>
        </div>
    </div>
</div>
