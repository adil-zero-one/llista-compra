<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| DashboardController: la pagina a la que llegas despues de loguearte
|--------------------------------------------------------------------------
|
| responde a una sola pregunta: "que listas puede abrir este usuario?"
| (el requisito de "gestionar que un usuario tenga mas de una lista")
|
|   - listas que el CREO        -> $user->listas()            (listas.user_id)
|   - listas COMPARTIDAS con el -> $user->listasCompartidas() (tabla lista_usuario)
|
| las dos relaciones estan en App\Models\User. aqui solo las pedimos a la
| base de datos y mandamos el resultado a la vista dashboard.blade.php
|
*/

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user(); // el usuario logueado (la ruta esta detras de `auth`)

        // withCount() añade a cada lista un atributo extra SIN hacer una consulta por lista
        // (evita el problema N+1):
        //   - productos_count    -> cuantos productos tiene la lista
        //   - completados_count  -> cuantos de esos estan marcados como completados
        // el segundo usa una condicion sobre la tabla pivote listas_productos,
        // que es donde Ramon guarda la columna `completado`
        $conteos = [
            'productos',
            'productos as completados_count' => function ($query) {
                $query->where('listas_productos.completado', true);
            },
        ];

        return view('dashboard', [
            'misListas' => $user->listas()
                ->withCount($conteos)
                ->latest()
                ->get(),

            // en las compartidas cargamos tambien al dueño (with('user')) para poner "De Anna".
            // escribimos 'listas.created_at' (con el nombre de la tabla) porque esta consulta
            // hace JOIN con la tabla pivote lista_usuario, que tambien tiene created_at:
            // un ->latest() a secas daria el error "ambiguous column".
            'listasCompartidas' => $user->listasCompartidas()
                ->with('user')
                ->withCount($conteos)
                ->latest('listas.created_at')
                ->get(),
        ]);
    }
}
