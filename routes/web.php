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

/* Route::resource('productos', ProductoController::class)->only([
    'index', 'show'
]);
 
Route::resource('lista', ListaController::class);

 */