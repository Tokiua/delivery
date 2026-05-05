<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class LoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Obtenemos la URL de la foto que Google nos da
            $avatarUrl = $googleUser->getAvatar();

            // Si tienes la columna 'avatar' en tu tabla 'users', esto la guardará.
            // Si no la tienes, avísame para darte la migración.
            $user = User::updateOrCreate([
                'email' => $googleUser->getEmail(),
            ], [
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'avatar' => $avatarUrl, // <--- SE GUARDA AQUÍ
                'password' => null, 
            ]);

            Auth::login($user);
            return redirect()->intended('dashboard');
            
        } catch (Exception $e) {
            return redirect('/')->with('error', 'Error al autenticar.');
        }
    }
}