<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use Illuminate\Http\Request;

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
        $lista->save();

        //$listas = Lista::all();
        return redirect()->route('lista.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lista = Lista::findOrFail($id);
        return view('lista.show', ["lista" => $lista, "id" => $id]);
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

        return redirect()->route('lista.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lista = Lista::findOrFail($id);
        $lista->delete();
        //lista::destroy($id); Esto es lo mismo que lo de arriba

        return redirect()->route('lista.index');
    }
}
