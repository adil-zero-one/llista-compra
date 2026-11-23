{{--
    UNA sola ventana de confirmacion para toda la web (eliminar lista, retirar acceso...).
    el boton que la abre le pasa los datos:

    <button type="button" class="btn btn-outline-danger"
        data-bs-toggle="modal" data-bs-target="#modalConfirmar"
        data-confirmar-action="{{ route('lista.destroy', $lista->id) }}"
        data-confirmar-titulo="Eliminar lista"
        data-confirmar-mensaje="¿Seguro que quieres eliminar «Compra»?"
        data-confirmar-boton="Eliminar">

    el JavaScript esta al final de layouts/master.blade.php.
    reemplaza al confirm() del navegador: se ve igual en todos sitios y funciona con teclado y lector de pantalla.
--}}
<div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="modalConfirmarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="" id="modalConfirmarForm">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h2 class="modal-title h5" id="modalConfirmarTitulo">Confirmar</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="modalConfirmarMensaje"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger" id="modalConfirmarBoton">Aceptar</button>
                </div>
            </form>
        </div>
    </div>
</div>
