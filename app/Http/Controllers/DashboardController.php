<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| DashboardController: la pagina a la que llegas despues de loguearte
|--------------------------------------------------------------------------
|
| responde a una sola pregunta: "que listas puede abrir este usuario?"
| que es el requisito de "gestionar que un usuario tenga mas de una lista":
|
|   - listas que el CREO (shopping_lists.owner_id = id del usuario)
|   - listas COMPARTIDAS con el  (filas de la tabla pivote shopping_list_user)
|
| las mostramos en dos grupos para que el usuario sepa siempre cuales son suyas.
|
| OJO PARA EL EQUIPO: este controlador depende de las relaciones definidas en
| App\Models\User (ownedLists / sharedLists) y de que ShoppingList tenga una
| relacion `products()`. mira GUIDE.md -> seccion 5.
|
*/
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user(); // el usuario logueado (la ruta esta detras de `auth`)

        // GUARDA TEMPORAL: mientras las migraciones de tu ramon no esten
        // fusionadas, esto me deja onstruir y ensenar login + dashboard en mi rama.
        // borrar este `if` y quedarte solo con la parte de abajo.
        // (withCount('products') tambien necesita la tabla `products`, por eso miramos las dos.)
        if (! Schema::hasTable('shopping_lists') || ! Schema::hasTable('products')) {
            return view('dashboard', [
                'ownedLists'  => collect(),
                'sharedLists' => collect(),
                'listsReady'  => false,
            ]);
        }

        return view('dashboard', [
            // withCount('products') agrega un atributo `products_count` a cada
            // lista con UNA subconsulta sql extra (sin el problema N+1)
            'ownedLists'  => $user->ownedLists()->withCount('products')->latest()->get(),

            // en las compartidas cargamos tambien el owner, para poner "de Anna".
            // escribimos 'shopping_lists.created_at' (con el nombre de la tabla)
            // porque esta consulta hace JOIN con la tabla pivote, que tambien
            // tiene created_at; un ->latest() a secas daria "ambiguous column".
            'sharedLists' => $user->sharedLists()
                ->with('owner')
                ->withCount('products')
                ->latest('shopping_lists.created_at')
                ->get(),

            'listsReady'  => true,
        ]);
    }
}
