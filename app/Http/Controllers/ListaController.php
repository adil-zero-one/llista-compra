<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ListaController extends Controller
{
    public function index()
    {

        $listas = Lista::query()->paginate(10);
        return view('lista.index', ["arrayListas" => $listas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lista.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate(
            [
                'nombre' => 'required|string|max:20',
            ],
            [], //mensajes personalizados
            [ // cambiar el nombre del atributo en los mensajes de aviso por error
                'nombre' => 'Nombre',
            ]
        );

        $lista = new Lista;
        $lista->nombre = $request->nombre;
        $lista->user_id = Auth::id();
        $lista->save();

        return redirect()->back()->with('success', 'Lista creada con éxito.');

        //$listas = Lista::all();
        //return redirect()->route('lista.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $lista = Lista::findOrFail($id);
        $categorias = Categoria::all();
        $categoriaId = $request->query('categoria_id');
        $productos = Producto::query();

        if ($categoriaId) {
            $productos->where('categoria_id', $categoriaId);
        }

        $productos->whereDoesntHave('listas', function ($query) use ($id) {
            $query->where('listas.id', $id);
        });

        return view('lista.show', [
            'lista' => $lista,
            'productos' => $productos->get(),
            'categorias' => $categorias,
            'categoriaId' => $categoriaId,
        ]);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lista = Lista::findOrFail($id);
        return view('lista.edit', ['lista' => $lista, "id" => $id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'nombre' => 'required|string|max:20',
            ],
            [], //mensajes personalizados
            [ // cambiar el nombre del atributo en los mensajes de aviso por error
                'nombre' => 'Nombre',
            ]
        );

        $lista = Lista::findOrFail($id);

        $lista->nombre = $request->nombre;
        $lista->save();

        return redirect()->back()->with('success', 'Lista editada con éxito.');
        //return redirect()->route('lista.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lista = Lista::findOrFail($id);
        $lista->delete();
        //lista::destroy($id); Esto es lo mismo que lo de arriba
        return redirect()->back()->with('success', 'Lista eliminada con éxito.');
        //return redirect()->route('lista.index');
    }


    // Añadir producto a la lista
    public function addProducto(Request $request, $listaId)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $lista = Lista::findOrFail($listaId);

        if ($lista->user_id != Auth::id()) {
            return redirect()->route('lista.index');
        }

        $lista->productos()->syncWithoutDetaching([
            $request->producto_id => [
                'cantidad' => $request->cantidad,
            ],
        ]);

        return redirect()->back()->with(
            'success',
            'Producto añadido a la lista con éxito.'
        );
    }

    // Eliminar producto de la lista
    public function removeProducto($listaId, $productoId)
    {
        $lista = Lista::findOrFail($listaId);

        if ($lista->user_id != Auth::id()) {
            return redirect()->route('lista.index');
        }

        $lista->productos()->detach($productoId);

        return redirect()->back()->with(
            'success',
            'Producto eliminado de la lista con éxito.'
        );
    }

    // Marcar o desmarcar un producto como completado
    public function toggleProducto($listaId, $productoId)
    {
        $lista = Lista::findOrFail($listaId);

        if ($lista->user_id != Auth::id()) {
            return redirect()->route('lista.index');
        }

        $producto = $lista->productos()
            ->where('productos.id', $productoId)
            ->firstOrFail();

        $completado = !$producto->pivot->completado;

        $lista->productos()->updateExistingPivot($productoId, [
            'completado' => $completado,
        ]);

        return redirect()->back();
    }
}
