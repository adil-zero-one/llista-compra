<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Lista;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        // Obtener todas las categorías
        $categorias = Categoria::all();

        // Obtener la categoría seleccionada
        $categoriaId = $request->query('categoria_id');

        // Preparar la consulta de productos
        $productos = Producto::with('categoria');

        // Filtrar por categoría si se ha seleccionado una
        if ($categoriaId) {
            $productos->where('categoria_id', $categoriaId);
        }

        // Buscar por nombre (?q=...)
        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $productos->where('nombre', 'like', '%' . $q . '%');
        }

        // Obtener los productos paginados (por nombre) y conservar los filtros en la URL
        $productos = $productos->orderBy('nombre')->paginate(12)->withQueryString();

        // Obtener las listas en las que se pueden añadir productos
        $listasDisponibles = $this->obtenerListasEditables();

        return view('producto.index', [
            'arrayProductos' => $productos,
            'categorias' => $categorias,
            'categoriaId' => $categoriaId,
            'q' => $q,
            'listasDisponibles' => $listasDisponibles
        ]);
    }

    public function show(string $id)
    {
        // Obtener el producto
        $producto = Producto::with('categoria')->findOrFail($id);

        // Obtener las listas en las que se pueden añadir productos
        $listasDisponibles = $this->obtenerListasEditables();

        return view('producto.show', [
            'producto' => $producto,
            'id' => $id,
            'listasDisponibles' => $listasDisponibles
        ]);
    }

    public function addLista(Request $request, string $id)
    {
        // Validar los datos recibidos del formulario
        $request->validate([
            'lista_id' => 'required|exists:listas,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        // Obtener la lista seleccionada
        $lista = Lista::findOrFail($request->lista_id);

        // Comprobar que somos propietarios o tenemos permiso de edición
        $listaEditable = $this->obtenerListasEditables()
            ->where('id', $lista->id)
            ->first();

        if (!$listaEditable) {
            abort(403, 'No tienes permiso para modificar esta lista.');
        }

        // Comprobar que el producto existe
        $producto = Producto::findOrFail($id);

        // Comprobar si el producto ya está en la lista
        $productoExistente = $lista->productos()
            ->where('productos.id', $producto->id)
            ->first();

        if ($productoExistente) {

            // Si ya existe, sumar la cantidad
            $cantidadTotal = $productoExistente->pivot->cantidad + $request->cantidad;

            $lista->productos()->updateExistingPivot($producto->id, [
                'cantidad' => $cantidadTotal
            ]);
        } else {

            // Si no existe, añadirlo a la lista
            $lista->productos()->attach($producto->id, [
                'cantidad' => $request->cantidad,
                'completado' => false
            ]);
        }

        return redirect()->back()->with(
            'success',
            'Producto añadido correctamente a la lista.'
        );
    }

    private function obtenerListasEditables()
    {
        // Obtener los ID de las listas compartidas donde tenemos permiso de edición
        $listasCompartidasIds = DB::table('lista_usuario')
            ->where('user_id', Auth::id())
            ->where('permiso', 'editar')
            ->pluck('lista_id');

        // Obtener nuestras listas y las listas compartidas que podemos editar
        return Lista::where('user_id', Auth::id())
            ->orWhereIn('id', $listasCompartidasIds)
            ->orderBy('nombre')
            ->get();
    }
}
