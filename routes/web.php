<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/producto', [ProductoController::class, 'index'])->name('producto.index');

Route::get('/producto/show/{id}', [ProductoController::class, 'show'])->name('producto.show');

Route::get('/lista', [ListaController::class, 'index'])->name('lista.index');

Route::get('/lista/create', [ListaController::class, 'create'])->name('lista.create');

Route::post('/lista/store', [ListaController::class, 'store'])->name('lista.store');

Route::get('/lista/edit/{id}', [ListaController::class, 'edit'])->name('lista.edit');

Route::get('/lista/show/{id}', [ListaController::class, 'show'])->name('lista.show');

Route::put('/lista/update/{id}', [ListaController::class, 'update'])->name('lista.update');

Route::delete('/lista/destroy/{id}', [ListaController::class, 'destroy'])->name('lista.destroy');

// Añadir un producto a la lista
Route::post('/lista/{lista}/producto', [ListaController::class, 'addProducto'])
    ->name('lista.addProducto');

// Quitar un producto de la lista
Route::delete('/lista/{lista}/producto/{producto}', [ListaController::class, 'removeProducto'])
    ->name('lista.removeProducto');

// Marcar un producto como completado o pendiente
Route::patch('/lista/{lista}/producto/{producto}/toggle', [ListaController::class, 'toggleProducto'])
    ->name('lista.producto.toggle');

    

/* Route::resource('productos', ProductoController::class)->only([
    'index', 'show'
]);
 
Route::resource('lista', ListaController::class);

 */
<?php

use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;

/* esta ruta esta definida ya en auth.php / */

/* Route::get('/', function () {
    return view('welcome');
}); */

// rout para llevar al login del google
/* Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback'); */

// con esta linea llamamos a las rutas controladas del auth / user en el directorio (DIR)
// auth.php (he pusto estas rutas ahi para evitar conflictos)
require __DIR__.'/auth.php';