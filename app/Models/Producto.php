<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['nombre', 'categoria_id'];

    // cada producto pertenece a UNA categoria (columna productos.categoria_id)
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // la misma relacion que Lista::productos() pero vista desde el producto:
    // en que listas esta este producto (tabla pivote listas_productos)
    public function listas()
    {
        return $this->belongsToMany(Lista::class, 'listas_productos')
            ->withPivot('cantidad', 'completado')
            ->withTimestamps();
    }
}
