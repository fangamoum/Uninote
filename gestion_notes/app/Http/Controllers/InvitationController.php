<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InvitationController extends Controller
{
    public function showForm($token)
    {
        try {
            $user = User::where('invite_token', $token)->firstOrFail();

            Log::channel('controller')->info('Lien d\'invitation ouvert', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => request()->ip(),
            ]);

            return view('invitation.form', compact('user'));
        } catch (\Exception $e) {
            Log::warning('Lien d\'invitation invalide ou expiré', [
                'token' => $token,
                'ip' => request()->ip(),
                'error' => $e->getMessage(),
            ]);

            abort(404);
        }
    }

    public function submitForm(Request $request, $token)
    {
        try {
            $user = User::where('invite_token', $token)->firstOrFail();

            $request->validate([
                'password' => 'required|confirmed|min:4',
            ]);

            $user->password = Hash::make($request->password);
            $user->invite_token = null;
            $user->save();

            Log::channel('controller')->info('Utilisateur a défini un mot de passe via une invitation', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            return redirect()->route('login')->with('success', 'Compte créé avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création du compte via invitation', [
                'token' => $token,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('login')->with('error_msg', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }
}
