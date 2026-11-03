<?php

/*
despues haz un merge
el usuario default de laravel, partes nuevos que se han añadido estan amrcados con (NUEVO)
*/

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
/* use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden; */
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Lista;

/* #[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])] */

class User extends Authenticatable
{
    public function listas()
    {
        return $this->hasMany(Lista::class);
    }

    public function listasCompartidas()
    {
        return $this->belongsToMany(Lista::class, 'lista_usuario')
            ->withPivot('permiso')
            ->withTimestamps();
    }

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /*
        columnas que pueden ser asgnados masivamente USER::CREATE([--]) / update..
        todo lo que no esta asignado aqui se ignora silencionamente con el create() o update()
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',          // [NUEVO
        'avatar',             // NUEVO
        'email_verified_at',  // NUEVO lo ponemos cuando google verifica el email
    ];

    /*
     * no incluimos estos cuando el modelo se convierte a json/array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'hashed' => convertiendo una contraseña y la guardamos a bcrypt hash
            'password' => 'hashed',
        ];
    }

    // -------------------------------------------
    // nuevo: relaciones con la llista de coompra
    // -------------------------------------------

    /**
     * llista este usuario ha creado entonces le partenece
     * un usuario -> muchas listas FK: shopping_lists.owner_id
     */
    public function ownedLists(): HasMany
    {
        return $this->hasMany(ShoppingList::class, 'owner_id');
    }

    /**
     * llistas otros usuarios han compartido con este usuario
     * Many-to-many desde la tabla pivot "shopping_list_user"
     * (columnas: shopping_list_id, user_id).
     */
    public function sharedLists(): BelongsToMany
    {
        return $this->belongsToMany(ShoppingList::class, 'shopping_list_user')
            ->withTimestamps();
    }
}