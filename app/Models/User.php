<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
| el usuario por defecto de laravel + lo nuevo para google (google_id, avatar)
| + las relaciones con las listas.
*/
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /*
     * columnas que se pueden asignar en masa: User::create([...]) / $user->update([...])
     * todo lo que no este aqui se ignora en silencio.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',          // id unico que google da a la cuenta
        'avatar',             // url de la foto de google
        'email_verified_at',  // lo ponemos cuando google verifica el email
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
            // 'hashed' => al asignar una contraseña se guarda cifrada (bcrypt) automaticamente
            'password' => 'hashed',
        ];
    }

    // -------------------------------------------
    // relaciones con las listas de la compra
    // -------------------------------------------

    /**
     * listas que este usuario ha CREADO (es el dueño).
     * un usuario -> muchas listas. FK: listas.user_id
     */
    public function listas(): HasMany
    {
        return $this->hasMany(Lista::class);
    }

    /**
     * listas que OTROS usuarios han compartido con este usuario.
     * muchos a muchos a traves de la tabla pivote `lista_usuario`,
     * que ademas guarda el permiso: 'ver' o 'editar'.
     */
    public function listasCompartidas(): BelongsToMany
    {
        return $this->belongsToMany(Lista::class, 'lista_usuario')
            ->withPivot('permiso')
            ->withTimestamps();
    }
}
