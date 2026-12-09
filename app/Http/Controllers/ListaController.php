<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListaController extends Controller
{
    // ==========================================
    // CRUD DE LISTAS
    // ==========================================

    /*
     * Conteos que se añaden a cada lista SIN hacer una consulta por lista (withCount) asi no cargamos el view:
     *   productos_count -> cuántos productos tiene
     *   completados_count -> cuántos están marcados como completados
     * (la columna `completado` vive en la tabla pivote listas_productos)
     */
    private function conteos(): array
    {
        return [
            'productos',
            'productos as completados_count' => function ($query) {
                $query->where('listas_productos.completado', true);
            },
        ];
    }

    // Mostrar las listas propias y compartidas (con filtro, búsqueda y orden)
    public function index(Request $request)
    {
        $userId = Auth::id();

        // parámetros de la URL (?tipo=...&q=...&orden=...), validados contra una lista blanca
        $tipo = $request->query('tipo', 'todas');
        if (!in_array($tipo, ['todas', 'propias', 'compartidas'], true)) {
            $tipo = 'todas';
        }

        $q = trim((string) $request->query('q', ''));

        $orden = $request->query('orden', 'recientes');
        if (!in_array($orden, ['recientes', 'antiguas', 'nombre'], true)) {
            $orden = 'recientes';
        }

        // condición "esta lista me la han compartido a mí"
        // esto es una funcion guardada en una variable (closure). la reutilizamos varias veces abajo.
        // use ($userId) -> deja usar la variable $userId de fuera dentro de la funcion
        $compartidaConmigo = function ($query) use ($userId) {
            $query->where('users.id', $userId);
        };

        // totales para los números de las pestañas
        $totales = [
            'propias' => Lista::where('user_id', $userId)->count(),
            // whereHas() -> solo las listas que tienen al menos un usuario compartido
            // que cumpla la condicion de la closure (que ese usuario sea yo)
            'compartidas' => Lista::whereHas('usuariosCompartidos', $compartidaConmigo)->count(),
        ];
        $totales['todas'] = $totales['propias'] + $totales['compartidas'];

        // consulta principal
        $consulta = Lista::query()
            ->with([
                'user',
                // solo MI fila de la tabla pivote, para saber mi permiso (ver / editar)
                'usuariosCompartidos' => $compartidaConmigo,
            ])
            ->withCount($this->conteos());

        if ($tipo === 'propias') {
            $consulta->where('user_id', $userId);
        } elseif ($tipo === 'compartidas') {
            $consulta->whereHas('usuariosCompartidos', $compartidaConmigo);
        } else {
            // agrupamos el OR dentro de un where(function) para que no rompa los demás filtros
            $consulta->where(function ($query) use ($userId, $compartidaConmigo) {
                $query->where('user_id', $userId)
                    ->orWhereHas('usuariosCompartidos', $compartidaConmigo);
            });
        }

        if ($q !== '') {
            /* consulta baase datos where like %elquebuscas% */
            $consulta->where('nombre', 'like', '%' . $q . '%');
        }

        if ($orden === 'nombre') {
            $consulta->orderBy('nombre');
        } elseif ($orden === 'antiguas') {
            $consulta->orderBy('id', 'asc');
        } else {
            $consulta->orderBy('id', 'desc');
        }

        // hasta aqui solo hemos ido montando la consulta; paginate() es lo que la ejecuta.
        // withQueryString() -> los enlaces de las paginas mantienen ?tipo, ?q y ?orden
        $listas = $consulta->paginate(9)->withQueryString();

        return view('lista.index', [
            'arrayListas' => $listas,
            'tipo' => $tipo,
            'q' => $q,
            'orden' => $orden,
            'totales' => $totales,
        ]);
    }

    // Mostrar el formulario para crear una lista
    public function create()
    {
        return view('lista.create');
    }

    // Guardar una nueva lista
    public function store(Request $request)
    {
        // max:40 = el tamaño de la columna listas.nombre (antes decía 20 y el resto de la columna se desperdiciaba)
        $validated = $request->validate(
            ['nombre' => ['required', 'string', 'max:40']],
            [
                'nombre.required' => 'Escribe un nombre para la lista.',
                'nombre.max' => 'El nombre no puede tener más de :max caracteres.',
            ]
        );

        $lista = Lista::create([
            'nombre' => $validated['nombre'],
            'user_id' => Auth::id(),
        ]);

        // Vamos directamente a la lista nueva: lo siguiente que quiere el usuario es añadir productos
        return redirect()->route('lista.show', $lista->id)
            ->with('success', 'Lista «' . $lista->nombre . '» creada. Ya puedes añadir productos.');
    }

    // Mostrar una lista con sus productos
    public function show(Request $request, string $id)
    {
        // 404 si la lista no existe o no tienes acceso
        $lista = $this->obtenerListaAccesible($id);

        $esPropietario = $lista->user_id == Auth::id();

        // permiso del usuario compartido ('ver' / 'editar'); null si es el propietario
        $permiso = null;
        if (!$esPropietario) {
            $filaCompartida = $lista->usuariosCompartidos()
                ->where('users.id', Auth::id())
                ->first();
            // ->pivot es la fila de la tabla pivote lista_usuario de ese usuario,
            // de ahi sacamos su permiso. si no se encuentra, por seguridad tratamos como 'ver'
            $permiso = $filaCompartida ? $filaCompartida->pivot->permiso : 'ver';
        }

        $puedeEditar = $esPropietario || $permiso === 'editar';

        // --- filtro de estado (?estado=pendientes|completados)
        $estado = $request->query('estado', 'todos');
        if (!in_array($estado, ['todos', 'pendientes', 'completados'], true)) {
            $estado = 'todos';
        }

        $total = $lista->productos()->count();
        $completados = $lista->productos()->wherePivot('completado', true)->count();

        // OJO: sin ->when(): dentro de un when() el objeto es el Builder y wherePivot() solo existe en la relación
        $consulta = $lista->productos()->with('categoria');

        if ($estado === 'pendientes') {
            $consulta->wherePivot('completado', false);
        } elseif ($estado === 'completados') {
            $consulta->wherePivot('completado', true);
        }

        // los pendientes primero, luego los completados; dentro de cada grupo, por nombre
        $items = $consulta
            ->orderBy('listas_productos.completado')
            ->orderBy('productos.nombre')
            ->paginate(15)
            ->withQueryString();

        // Productos que se pueden añadir (los que aún no están en la lista), agrupados por categoría
        $disponibles = collect();
        if ($puedeEditar) {
            // ids de los productos que ya estan en la lista, para no ofrecerlos otra vez
            $enLista = $lista->productos()->pluck('productos.id');

            $disponibles = Producto::with('categoria')
                ->whereNotIn('id', $enLista)
                ->orderBy('nombre')
                ->get()
                // groupBy() agrupa la coleccion por el nombre de la categoria:
                // ['Carne' => [...productos], 'Fruta' => [...]]. sortKeys() ordena esos grupos por nombre
                ->groupBy(function ($producto) {
                    return $producto->categoria ? $producto->categoria->nombre : 'Sin categoría';
                })
                ->sortKeys();
        }

        return view('lista.show', [
            'lista' => $lista,
            'items' => $items,
            'total' => $total,
            'completados' => $completados,
            'estado' => $estado,
            'disponibles' => $disponibles,
            'esPropietario' => $esPropietario,
            'permiso' => $permiso,
            'puedeEditar' => $puedeEditar,
            // a cuántas personas ha compartido el propietario esta lista (para el aviso de la cabecera)
            'numCompartidos' => $esPropietario ? $lista->usuariosCompartidos()->count() : 0,
        ]);
    }

    // Mostrar el formulario para editar una lista (solo el propietario)
    public function edit(string $id)
    {
        $lista = $this->obtenerListaPropia($id);

        return view('lista.edit', ['lista' => $lista]);
    }

    // Actualizar una lista (solo el propietario)
    public function update(Request $request, string $id)
    {
        $lista = $this->obtenerListaPropia($id);

        $validated = $request->validate(
            ['nombre' => ['required', 'string', 'max:40']],
            [
                'nombre.required' => 'Escribe un nombre para la lista.',
                'nombre.max' => 'El nombre no puede tener más de :max caracteres.',
            ]
        );

        $lista->nombre = $validated['nombre'];
        $lista->save();

        return redirect()->route('lista.show', $lista->id)
            ->with('success', 'Nombre de la lista actualizado.');
    }

    // Eliminar una lista (solo el propietario).
    // ANTES: cualquier usuario con permiso de edición podía borrar la lista del propietario,
    // y redirect()->back() desde la propia lista llevaba a una página 404.
    public function destroy(string $id)
    {
        $lista = $this->obtenerListaPropia($id);
        $nombre = $lista->nombre;
        $lista->delete();

        return redirect()->route('lista.index')
            ->with('success', 'Lista «' . $nombre . '» eliminada.');
    }


    // ==========================================
    // COMPARTIR Y GESTIONAR PERMISOS
    // ==========================================

    // Compartir una lista con otro usuario
    public function compartir(Request $request, string $id)
    {
        // Comprobar que la lista pertenece al usuario actual
        $lista = $this->obtenerListaPropia($id);

        // Validar los datos del formulario
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'permiso' => 'required|in:ver,editar',
        ]);

        // Buscar al usuario por su correo electrónico
        $usuario = User::where('email', $request->email)->firstOrFail();

        // Evitar compartir la lista con uno mismo
        if ($usuario->id == Auth::id()) {
            return back()->withErrors([
                'email' => 'No puedes compartir una lista contigo mismo.'
            ])->withInput();
        }

        // Comprobar si la lista ya está compartida con ese usuario
        $yaCompartida = $lista->usuariosCompartidos()
            ->where('users.id', $usuario->id)
            ->exists();

        if ($yaCompartida) {
            return back()->withErrors([
                'email' => 'Esta lista ya está compartida con ese usuario.'
            ])->withInput();
        }

        // Guardar la relación y el permiso
        // attach() crea la fila en la tabla pivote lista_usuario (lista_id + user_id + permiso)
        $lista->usuariosCompartidos()->attach($usuario->id, [
            'permiso' => $request->permiso
        ]);

        return redirect()->route('lista.show', $lista->id)
            ->with('success', 'Lista compartida correctamente.');
    }

    // Mostrar el formulario para compartir una lista
    public function mostrarFormularioCompartir(string $id)
    {
        $lista = $this->obtenerListaPropia($id);

        return view('lista.compartir', [
            'lista' => $lista
        ]);
    }

    // Mostrar los usuarios con los que se ha compartido una lista
    public function gestionarCompartidos(string $id)
    {
        $lista = $this->obtenerListaPropia($id);

        $usuarios = $lista->usuariosCompartidos()->paginate(10);

        return view('lista.compartidos', [
            'lista' => $lista,
            'usuarios' => $usuarios
        ]);
    }

    // Cambiar el permiso de un usuario
    public function actualizarPermiso(Request $request, string $id, string $usuarioId)
    {
        $lista = $this->obtenerListaPropia($id);

        $request->validate([
            'permiso' => 'required|in:ver,editar'
        ]);

        // solo cambia la columna permiso de la fila que ya existe en lista_usuario
        $lista->usuariosCompartidos()->updateExistingPivot($usuarioId, [
            'permiso' => $request->permiso
        ]);

        return back()->with('success', 'Permiso actualizado correctamente.');
    }

    // Eliminar el acceso de un usuario a una lista compartida
    public function eliminarCompartido(string $id, string $usuarioId)
    {
        $lista = $this->obtenerListaPropia($id);

        // detach() borra la fila de la tabla pivote: el usuario deja de ver la lista,
        // pero ni la lista ni el usuario se borran
        $lista->usuariosCompartidos()->detach($usuarioId);

        return back()->with('success', 'Se ha retirado el acceso al usuario.');
    }


    // ==========================================
    // GESTIÓN DE PRODUCTOS DE UNA LISTA
    // ==========================================

    // Añadir un producto a la lista
    public function addProducto(Request $request, string $lista)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $lista = $this->obtenerListaEditable($lista);

        // syncWithoutDetaching(): si el producto no esta en la lista lo añade,
        // si ya esta le actualiza la cantidad. y NO quita los otros productos
        // (un sync() normal si quitaria todos los que no vengan en el array)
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

    // Eliminar una cantidad de un producto de la lista
    public function removeProducto(Request $request, string $lista, string $producto)
    {
        // Comprobar que el usuario puede editar la lista
        $lista = $this->obtenerListaEditable($lista);

        // Validar la cantidad que se quiere eliminar
        $request->validate([
            'cantidad' => 'required|integer|min:1',
        ]);

        // Buscar el producto dentro de la lista
        $productoLista = $lista->productos()
            ->where('productos.id', $producto)
            ->firstOrFail();

        // Obtener las unidades actuales y las que se quieren eliminar
        $cantidadActual = $productoLista->pivot->cantidad;
        $cantidadEliminar = $request->cantidad;

        // Comprobar que no se eliminen más unidades de las disponibles
        if ($cantidadEliminar > $cantidadActual) {
            return redirect()->back()->withErrors([
                'cantidad' => 'No puedes eliminar más unidades de las disponibles.'
            ]);
        }

        // Calcular las unidades restantes
        $cantidadRestante = $cantidadActual - $cantidadEliminar;

        // Si no quedan unidades, eliminar el producto de la lista
        if ($cantidadRestante == 0) {
            $lista->productos()->detach($producto);
        } else {
            // Si quedan unidades, actualizar la cantidad
            $lista->productos()->updateExistingPivot($producto, [
                'cantidad' => $cantidadRestante
            ]);
        }

        return redirect()->back()->with(
            'success',
            'Cantidad eliminada correctamente.'
        );
    }

    // Marcar o desmarcar un producto como completado
    public function toggleProducto(string $lista, string $producto)
    {
        $lista = $this->obtenerListaEditable($lista);

        $productoLista = $lista->productos()
            ->where('productos.id', $producto)
            ->firstOrFail();

        // ! invierte el valor: si estaba completado pasa a pendiente y al reves
        $completado = !$productoLista->pivot->completado;

        $lista->productos()->updateExistingPivot($producto, [
            'completado' => $completado,
        ]);

        return redirect()->back();
    }


    // ==========================================
    // MÉTODOS AUXILIARES DE PERMISOS
    // ==========================================

    // Obtener una lista que pertenezca al usuario actual
    private function obtenerListaPropia(string $id)
    {
        // busca la lista con ese id PERO solo entre las mias.
        // si no existe o es de otro usuario -> findOrFail() da un error 404
        return Lista::where('user_id', Auth::id())
            ->findOrFail($id);
    }

    // Obtener una lista a la que el usuario tenga acceso
    private function obtenerListaAccesible(string $id)
    {
        $lista = Lista::findOrFail($id);

        $esPropietario = $lista->user_id == Auth::id();

        // exists() solo pregunta si hay alguna fila (true/false), no carga los datos
        $esCompartida = $lista->usuariosCompartidos()
            ->where('users.id', Auth::id())
            ->exists();

        if (!$esPropietario && !$esCompartida) {
            abort(404);
        }

        return $lista;
    }

    // Comprobar que el usuario puede editar una lista
    private function obtenerListaEditable(string $id)
    {
        $lista = $this->obtenerListaAccesible($id);

        // El propietario siempre puede editar
        if ($lista->user_id == Auth::id()) {
            return $lista;
        }

        // Comprobar si el usuario tiene permiso de edición
        $usuarioCompartido = $lista->usuariosCompartidos()
            ->where('users.id', Auth::id())
            ->first();

        if ($usuarioCompartido) {
            $permiso = $usuarioCompartido->pivot->permiso;
        } else {
            $permiso = 'ver';
        }

        if ($permiso != 'editar') {
            abort(403, 'No tienes permiso para modificar esta lista.');
        }

        return $lista;
    }
}
