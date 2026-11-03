<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Lista extends Model
{
    /** @use HasFactory<\Database\Factories\ListaFactory> */
    use HasFactory;

    protected $fillable = ['nombre', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'listas_productos')
            ->withPivot('cantidad', 'completado')
            ->withTimestamps();
    }

    public function usuariosCompartidos()
    {
        return $this->belongsToMany(User::class, 'lista_usuario')
            ->withPivot('permiso')
            ->withTimestamps();
    }
}
