<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['nombre'];

    // una categoria tiene muchos productos (hasMany).
    // es la otra cara de Producto::categoria()
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
