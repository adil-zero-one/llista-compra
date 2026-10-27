<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        $productos = Producto::query()->paginate(10);
        return view('producto.index', ["arrayCategorias" => $categorias,"arrayProductos" => $productos]);
    }

    public function show(string $id)
    {
        $producto = Producto::findOrFail($id);
        return view('producto.show', ["producto" => $producto, "id" => $id]);
    }
}
