<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\AuthRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(){
        Log::channel('controller')->info('[AuthController] Affichage de la page de connexion');
        return view('Auth.login');
    }

   public function handlogin(Request $request)
{
    $email = $request->email;
    $password = $request->password;

    Log::channel('controller')->info('[AuthController] Tentative de connexion', [
        'email' => $email,
        'ip' => $request->ip(),
    ]);

    // Récupérer l'utilisateur par email
    $user = User::where('email', $email)->first();

    if (!$user) {
        Log::channel('controller')->warning('Email non trouvé', [
            'email' => $email,
            'ip' => $request->ip(),
        ]);
        return redirect()->back()->with('error_msg', 'Email non trouvé.');
    }

    if ($user->role === 'student') {
        $expectedEmail = strtoupper($user->student_code) . '@supmti.com';

        if (strtoupper($email) === strtoupper($expectedEmail) && Hash::check($password, $user->password)) {
            Auth::login($user);

            Log::channel('controller')->info('Connexion réussie pour étudiant', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'ip' => $request->ip(),
            ]);

            return redirect()->route('accueil');
        } else {
            Log::channel('controller')->warning('Échec de connexion étudiant : email ou mot de passe invalide', [
                'email' => $email,
                'ip' => $request->ip(),
            ]);
            return redirect()->back()->with('error_msg', 'Email ou mot de passe étudiant incorrect.');
        }
    }

    // Connexion classique pour admin et assistant
    if (Auth::attempt(['email' => $email, 'password' => $password])) {
        $user = Auth::user();

        Log::channel('controller')->info('Connexion réussie', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        // Redirection selon le rôle
        if ($user->role === 'admin') {
            return redirect()->route('dashbord');
        } elseif ($user->role === 'assistant') {
            return redirect()->route('dashbord');
        }
        elseif ($user->role === 'student') {
            return redirect()->route('accueil');
        }
         else {
            return redirect()->route('login');
        }
    }

    Log::channel('controller')->warning('Échec de la tentative de connexion : mauvais mot de passe', [
        'email' => $email,
        'ip' => $request->ip(),
    ]);

    return redirect()->back()->with('error_msg', 'Mot de passe incorrect.');
}

}
