<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\ProductoController;

// Cargar las rutas de autenticación
require __DIR__ . '/auth.php';

// Página principal: accesible sin iniciar sesión
Route::get('/', function () {
    return view('home');
})->name('home');

// Rutas que requieren iniciar sesión
Route::middleware('auth')->group(function () {

    // Rutas de productos
    Route::get('/producto', [ProductoController::class, 'index'])
        ->name('producto.index');

    Route::get('/producto/show/{id}', [ProductoController::class, 'show'])
        ->name('producto.show');

    // Añadir un producto a una lista desde el catálogo
    Route::post('/producto/{id}/add-lista', [ProductoController::class, 'addLista'])
        ->name('producto.addLista');

    // Rutas de listas
    Route::get('/lista', [ListaController::class, 'index'])
        ->name('lista.index');

    Route::get('/lista/compartidas', [ListaController::class, 'compartidas'])
        ->name('lista.compartidas');

    Route::get('/lista/create', [ListaController::class, 'create'])
        ->name('lista.create');

    Route::post('/lista/store', [ListaController::class, 'store'])
        ->name('lista.store');

    Route::get('/lista/edit/{id}', [ListaController::class, 'edit'])
        ->name('lista.edit');

    Route::get('/lista/show/{id}', [ListaController::class, 'show'])
        ->name('lista.show');

    Route::put('/lista/update/{id}', [ListaController::class, 'update'])
        ->name('lista.update');

    Route::delete('/lista/destroy/{id}', [ListaController::class, 'destroy'])
        ->name('lista.destroy');

    // Añadir un producto a la lista
    Route::post('/lista/{lista}/producto', [ListaController::class, 'addProducto'])
        ->name('lista.addProducto');

    // Quitar un producto de la lista
    Route::delete('/lista/{lista}/producto/{producto}', [ListaController::class, 'removeProducto'])
        ->name('lista.removeProducto');

    // Marcar un producto como completado o pendiente
    Route::patch('/lista/{lista}/producto/{producto}/toggle', [ListaController::class, 'toggleProducto'])
        ->name('lista.producto.toggle');

    // Compartir listas
    Route::get('/lista/{id}/compartir', [ListaController::class, 'mostrarFormularioCompartir'])
        ->name('lista.compartir.form');

    Route::post('/lista/{id}/compartir', [ListaController::class, 'compartir'])
        ->name('lista.compartir');

    // Gestionar usuarios compartidos
    Route::get('/lista/{id}/compartidos', [ListaController::class, 'gestionarCompartidos'])
        ->name('lista.compartidos');

    Route::put('/lista/{id}/compartidos/{usuarioId}', [ListaController::class, 'actualizarPermiso'])
        ->name('lista.compartidos.actualizar');

    Route::delete('/lista/{id}/compartidos/{usuarioId}', [ListaController::class, 'eliminarCompartido'])
        ->name('lista.compartidos.eliminar');
});
