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