<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| agregamos a users las columnas para el login con google
|--------------------------------------------------------------------------
 
  por que una migracion nueva y no tocar la de create_users_table?
  porque mi companero tambien esta metiendo migraciones en su rama. si los
  dos editamos el mismo archivo, git nos da conflicto. un archivo aparte que
  solo modifica la tabla se fusiona sin problemas.
 
  que añadimos:
    - google_id: el id unico que google le da a cada cuenta. lo guardamos 
    para reconocer al usuario la proxima vez, aunque cambie de email en google.

    - avatar: url de su foto de google (la usamos en el dashboard).

    - password: pasa a ser nullable. quien entra solo con google nunca pone
     password, asi que la columna tiene que aceptar NULL.
 
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // unique() => dos usuarios nunca pueden tener la misma cuenta de google
            // nullable() => los que se registran con email/password no tienen google_id
            $table->string('google_id')->nullable()->unique()->after('email');

            // las urls de avatar de google pueden ser largas, por eso text y no string(255)
            $table->text('avatar')->nullable()->after('google_id');

            // ->change() modifica una columna que ya existe (viene de serie desde laravel 11)
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['google_id', 'avatar']);

            // ojo: no devolvemos password a NOT NULL porque si hay usuarios de
            // google con password NULL, el rollback podria fallar
        });
    }
};
