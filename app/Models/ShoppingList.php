<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/*
|--------------------------------------------------------------------------
| ShoppingList: una fila de la tabla `shopping_lists`
|--------------------------------------------------------------------------
|
| este es EL modelo del que habla el dashboard. cada `$list` que ves en
| dashboard.blade.php / list-card.blade.php es una instancia de esta clase.
|
| !!! ESTE ARCHIVO ES DE MI COMPANERO !!!
| si el ya creo app/Models/ShoppingList.php (u otro nombre), quedate con EL
| suyo y solo asegurate de que tenga las 3 relaciones de abajo:
| owner(), members(), products(). si les puso otros nombres, mira
| "Renombrar" en GUIDE.md seccion 5.
|
| tabla `shopping_lists` esperada:
|     id | name | owner_id (FK -> users.id) | created_at | updated_at
|
| tabla pivote `shopping_list_user` esperada (con quien se comparte la lista):
|     id | shopping_list_id | user_id | created_at | updated_at
|
*/
class ShoppingList extends Model
{
    // laravel adivinaria el nombre "shopping_lists" por el de la clase, pero
    // escribirlo deja claro que tabla es y evita sorpresas
    protected $table = 'shopping_lists';

    protected $fillable = ['name', 'owner_id'];

    /**
     * la persona que CREO la lista.
     * el dashboard lo usa para poner "de Anna" en las listas compartidas.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * las personas con las que se COMPARTIO la lista (sin contar al dueno).
     * es la inversa de User::sharedLists().
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'shopping_list_user')
            ->withTimestamps();
    }

    /**
     * los productos que hay dentro de la lista.
     * necesita una columna `shopping_list_id` en la tabla `products`.
     * el dashboard solo la usa para contarlos (withCount('products')).
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * ayudante para los controladores de tu companero:
     * "puede este usuario abrir/editar esta lista?" = es dueno O miembro.
     */
    public function isAccessibleBy(User $user): bool
    {
        return $this->owner_id === $user->id
            || $this->members()->whereKey($user->id)->exists();
    }
}
