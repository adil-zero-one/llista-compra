<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ListaController extends Controller
{
    // ==========================================
    // CRUD DE LISTAS
    // ==========================================

    // Mostrar las listas propias y compartidas
    public function index(Request $request)
    {
        // Obtener el filtro seleccionado
        $tipo = $request->query('tipo', 'todas');

        // Obtener los identificadores de las listas propias
        $listasPropias = Lista::where('user_id', Auth::id())
            ->pluck('id');

        $listasCompartidas = User::find(Auth::id())
            ->listasCompartidas()
            ->pluck('listas.id');

        // Seleccionar las listas según el filtro
        if ($tipo == 'propias') {
            $ids = $listasPropias;
        } elseif ($tipo == 'compartidas') {
            $ids = $listasCompartidas;
        } else {
            // Unir los identificadores propios y compartidos
            // Crear un array vacío para guardar los identificadores
            $ids = [];

            // Añadir los identificadores de las listas propias
            foreach ($listasPropias as $id) {
                $ids[] = $id;
            }

            // Añadir los identificadores de las listas compartidas
            foreach ($listasCompartidas as $id) {
                // Comprobar que el identificador no esté ya añadido
                if (!in_array($id, $ids)) {
                    $ids[] = $id;
                }
            }
        }

        // Obtener las listas y paginar los resultados
        $listas = Lista::with('user')
            ->whereIn('id', $ids)
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('lista.index', [
            'arrayListas' => $listas,
            'tipo' => $tipo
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
        $validated = $request->validate(
            [
                'nombre' => 'required|string|max:20',
            ],
            [],
            [
                'nombre' => 'Nombre',
            ]
        );

        $lista = new Lista;
        $lista->nombre = $validated['nombre'];
        $lista->user_id = Auth::id();
        $lista->save();

        return redirect()->route('lista.index')
            ->with('success', 'Lista creada con éxito.');
    }

    // Mostrar una lista y sus productos disponibles
    public function show(Request $request, string $id)
    {
        // Obtener la lista y comprobar que el usuario tiene acceso
        $lista = $this->obtenerListaAccesible($id);

        // Obtener los productos incluidos en la lista y paginarlos
        $productosLista = $lista->productos()
            ->paginate(10)
            ->withQueryString();

        // Obtener todas las categorías
        $categorias = Categoria::all();

        // Obtener la categoría seleccionada
        $categoriaId = $request->query('categoria_id');

        // Preparar la consulta de productos disponibles
        $productos = Producto::query();

        // Filtrar por categoría si se ha seleccionado una
        if ($categoriaId) {
            $productos->where('categoria_id', $categoriaId);
        } else {
            // Si no hay categoría seleccionada, no mostrar productos
            $productos->whereNull('id');
        }

        // Obtener los identificadores de los productos de la lista
        $productosEnLista = $lista->productos()
            ->pluck('productos.id');

        // Excluir los productos que ya están en la lista
        $productos->whereNotIn('id', $productosEnLista);

        // Obtener los productos disponibles
        $productos = $productos->get();

        // Comprobar si el usuario es el propietario
        $esPropietario = $lista->user_id == Auth::id();

        // Comprobar si el usuario compartido tiene permiso de edición
        $usuarioCompartido = $lista->usuariosCompartidos()
            ->where('users.id', Auth::id())
            ->first();

        $tienePermisoEditar = false;

        if ($usuarioCompartido && $usuarioCompartido->pivot->permiso == 'editar') {
            $tienePermisoEditar = true;
        }

        // Determinar si puede editar
        $puedeEditar = $esPropietario || $tienePermisoEditar;

        return view('lista.show', [
            'lista' => $lista,
            'categorias' => $categorias,
            'productos' => $productos,
            'productosLista' => $productosLista,
            'puedeEditar' => $puedeEditar,
            'categoriaId' => $categoriaId
        ]);
    }

    // Mostrar el formulario para editar una lista
    public function edit(string $id)
    {
        $lista = $this->obtenerListaEditable($id);

        return view('lista.edit', [
            'lista' => $lista,
            'id' => $id
        ]);
    }

    // Actualizar una lista
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'nombre' => 'required|string|max:20',
            ],
            [],
            [
                'nombre' => 'Nombre',
            ]
        );

        $lista = $this->obtenerListaEditable($id);

        $lista->nombre = $request->nombre;
        $lista->save();

        return redirect()->route('lista.index')
            ->with('success', 'Lista editada con éxito.');
    }

    // Eliminar una lista
    public function destroy(string $id)
    {
        $lista = $this->obtenerListaEditable($id);
        $lista->delete();

        return redirect()->back()
            ->with('success', 'Lista eliminada con éxito.');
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

        $lista->usuariosCompartidos()->updateExistingPivot($usuarioId, [
            'permiso' => $request->permiso
        ]);

        return back()->with('success', 'Permiso actualizado correctamente.');
    }

    // Eliminar el acceso de un usuario a una lista compartida
    public function eliminarCompartido(string $id, string $usuarioId)
    {
        $lista = $this->obtenerListaPropia($id);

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
        return Lista::where('user_id', Auth::id())
            ->findOrFail($id);
    }

    // Obtener una lista a la que el usuario tenga acceso
    private function obtenerListaAccesible(string $id)
    {
        $lista = Lista::findOrFail($id);

        $esPropietario = $lista->user_id == Auth::id();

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
