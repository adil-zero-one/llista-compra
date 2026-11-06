<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/*
|-------------------------------------------------------------------------- 
   ProfileController: ver y editar el perfil del usuario logueado
|--------------------------------------------------------------------------

tres metodos, tres rutas (todas detras del middleware 'auth', en les routes/auth.php):
   edit() es un get barra perfil -> muestra la pagina con los 2 formularios
   update() PUT  /perfil  -> guarda nombre + email
   updatePassword() PUT  /perfil/password  -> cambia (o crea) la contraseña

asi con los usuarios de google: entraron SIN contraseña (password = NULL).
si no tienen contraseña no hace falta pedirles la "actual"; al crearla
pueden entrar tambien con email + contraseña (los dos metodos de login).

*/

class ProfileController extends Controller
{

    /**
     * Show the form for editing the specified resource.
     */
    /* returnamos la vista directa sin enlaces (pruebas laravel moderno) */
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', ['user' => $user,
        /* Aqui filled() para verificar que non es ni null ni vacio
            la vista lo usa para decidir si pide la contraseña actual y para mostrar las
            etiquetas de "como entras"
        */
            'tienePassword' => filled($user->password)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            // max: 40 porque la columna users.name es string(40) (migradon del mr Ramon)
            'name' => ['required', 'string', 'max:40'],
            //unique:users, email => no puede repitirse el email del otro usuario
            //->ignore($user-id) => ...pero si puede quedarse con el suyo
            'email' => ['required', 'email', 'max:255', Rule::unique('user', 'email')->ignore($user->id)],
        ]);

        $user->update($data);

        return redirect()->route('profile.edit')
        ->with('success', 'Perfil se ha actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            //confirmed 0> tiene que coincidir con el campo password_confirmation

            'password' => ['required', 'confirmed', Password::min(8)],
        ];

        /* solo pedimos la contraseña actual si ya tiene una.
        la regla current_password comprueba que sea la del usuario logeado
        */
        if(filled($user->password)){
            $rules['current_password'] = ['required', 'current_password'];
        }

        $request->validate($rules);

        // el modelo User tiene 'password' hashed en los casts, asi que
        // laravel la guarda ya cifrada y nunca en texto plano

        $user->update(['password' => $request->password]);

        return redirect()->route('profile.edit')->with('success', 'Contrseña guardada correctamente.');
    }

}
