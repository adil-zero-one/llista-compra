<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/*
-----------------------------------------------------
AuthController — login metodo 2: email + password
-----------------------------------------------------

si llegamos a instalar breeze (genera lo mismo que hace este controlador (y mas))
podemos hacerlo y elliminaremos este controlador sus rutas y las dos vistas (views)

lo que hay aqui escrito es visible y facil de explicar
*/
class AuthController extends Controller
{
    // ---- muestra los furmolarios

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    // ---- procesar los formularios

    public function login(Request $request): RedirectResponse
    {
        // validate() redirige con los errores si falla algo
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt() mira el usuario con el email y compara la contraseña
        // con el hash guardado en la base de datos. usuarios de google tienen contraseña null
        // entonces si no usan el button de google este apartado les fallara
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no son correctas.'])
                ->onlyInput('email'); // deja el email escrito en el input, nnunca la contraseña
        }

        // Seguridad crea una nueva session id para el login (evita la fijación de sesión)
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // max:40 porque la columna users.name es string(40)
            'name'     => ['required', 'string', 'max:40'],
            // unique:users => el email no se podra registrar dos veces.
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // el modelo User tiene 'password' => 'hashed' en los casts, asi que laravel
        // la cifra solo. nunca guardes contraseñas en texto plano!
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // ---- Logout

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // destrozar los datos de la session y generar un token CSRF nuevo
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
