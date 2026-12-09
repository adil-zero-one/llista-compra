<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Lista extends Model
{
    protected $fillable = ['nombre', 'user_id'];

    // el dueño de la lista. belongsTo = esta lista pertenece a UN usuario
    // (laravel usa la columna listas.user_id para encontrarlo)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relacion muchos a muchos: una lista tiene muchos productos y un producto
    // puede estar en muchas listas. se guarda en la tabla intermedia (pivote)
    // `listas_productos`, que tiene lista_id + producto_id.
    // withPivot() -> ademas leemos las columnas extra de esa tabla: cantidad y completado
    // (se usan asi: $producto->pivot->cantidad)
    // withTimestamps() -> laravel rellena created_at/updated_at de la tabla pivote
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'listas_productos')
            ->withPivot('cantidad', 'completado')
            ->withTimestamps();
    }

    // los usuarios con los que el dueño ha compartido esta lista.
    // tambien muchos a muchos, con la tabla pivote `lista_usuario`,
    // y la columna extra `permiso` ('ver' o 'editar') -> $usuario->pivot->permiso
    public function usuariosCompartidos()
    {
        return $this->belongsToMany(User::class, 'lista_usuario')
            ->withPivot('permiso')
            ->withTimestamps();
    }
}
