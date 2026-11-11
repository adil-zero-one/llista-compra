<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/*
|--------------------------------------------------------------------------
| GoogleController: login con google (oauth 2.0 con laravel socialite)
|--------------------------------------------------------------------------
|
|   1. el usuario pulsa "continua amb google" -> GET /auth/google
|   2. redirect() manda el navegador a la pagina de login de google.
|   3. el usuario entra en google (nosotros NUNCA vemos su password de google).
|   4. google devuelve el navegador a nuestra web -> GET /auth/google/callback
|      con un "code" temporal en la url.
|   5. callback() deja que socialite cambie ese code por el perfil del usuario
|      (id, nombre, email, avatar).
|   6. buscamos o creamos la fila en nuestra tabla `users` y lo logueamos con
|      la sesion normal de laravel (Auth::login).
|
| despues del paso 6 es un usuario laravel normal: auth()->user(), el
| middleware `auth`, etc. funcionan igual que con email + password.
|
*/
class GoogleController extends Controller
{
    /**
     * pasos 1-2: mandar al usuario a google.
     */
    public function redirect(): RedirectResponse
    {
        // socialite construye la url de google (con nuestro client id, la url
        // de retorno y un valor "state" aleatorio que protege contra ataques
        // csrf) y nos devuelve la redireccion hacia ella.
        return Socialite::driver('google')->redirect();
    }

    /**
     * pasos 4-6: google devuelve al usuario aqui.
     */
    public function callback(): RedirectResponse
    {
        try {
            // socialite lee el ?code=... de la peticion, valida el "state",
            // llama a la api de google y nos da un objeto de usuario normalizado
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            // causas tipicas: el usuario le dio a "cancelar" en google, la
            // sesion caduco, o las credenciales del .env estan mal.
            // guardamos el error real en el log y al usuario le mostramos algo amable.
            Log::warning('Google login failed: '.$e->getMessage());

            return redirect()->route('login')
                ->withErrors(['email' => 'No se ha podido iniciar sesión con Google. Inténtalo de nuevo.']);
        }

        // google nos dice si ha verificado el email. solo nos fiamos del email
        // (para enlazar cuentas) si esto es true.
        // ($googleUser->user es el array crudo que devolvio google. la clave se
        // llama "email_verified" en la api actual y "verified_email" en la antigua.)
        $emailIsVerified = (bool) ($googleUser->user['email_verified']
            ?? $googleUser->user['verified_email']
            ?? false);

        if (! $googleUser->getEmail() || ! $emailIsVerified) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tu cuenta de Google no tiene un correo verificado.']);
        }

        $user = $this->findOrCreateUser($googleUser);

        // logueamos al usuario. el segundo argumento (true) es "recuerdame", asi
        // la sesion sobrevive aunque cierre el navegador.
        Auth::login($user, remember: true);

        // intended() lo manda a la pagina que queria originalmente (si el
        // middleware `auth` lo mando al login), y si no, al dashboard.
        return redirect()->intended(route('dashboard'));
    }

    /**
     * decide que usuario local corresponde a este perfil de google.
     *
     * hay 3 situaciones posibles:
     *   A) ya conocemos esta cuenta de google -> usamos ese usuario.
     *   B) no conocemos el google id pero el email ya existe
     *      (ej: se registro con email+password, o alguien le compartio una
     *      lista con su email) -> ENLAZAMOS el google id a ese usuario.
     *   C) persona nueva -> creamos el usuario.
     */
    private function findOrCreateUser($googleUser): User
    {
        // --- situacion A: usuario de google que vuelve ----------------------
        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            // refrescamos el avatar por si lo cambio en google
            $user->update(['avatar' => $googleUser->getAvatar()]);

            return $user;
        }

        // --- situacion B: el mismo email ya esta registrado
        // esto es lo que hace que funcione "dos metodos de login, una cuenta":
        // quien se registro con email+password y luego pulsa "continua amb
        // google" entra en LA MISMA cuenta (y por tanto con las mismas listas).
        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            $user->update([
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                // google ya verifico el email, asi que lo marcamos como verificado
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);

            return $user;
        }

        // --- situacion C: usuario nuevo
        // Str::limit(..., 40, '') recorta el nombre a 40 caracteres SIN añadir "...",
        // porque la columna users.name es string(40) y si el nombre de google es mas
        // largo mysql daria el error "Data too long" y el login fallaria con un 500
        return User::create([
            'name'              => Str::limit($googleUser->getName() ?: $googleUser->getEmail(), 40, ''),
            'email'             => $googleUser->getEmail(),
            'google_id'         => $googleUser->getId(),
            'avatar'            => $googleUser->getAvatar(),
            'email_verified_at' => now(),
            // sin password: esta cuenta entra con google (la columna es nullable)
            'password'          => null,
        ]);
    }
}
