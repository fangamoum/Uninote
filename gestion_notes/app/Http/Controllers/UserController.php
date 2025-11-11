<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\UserInvitationMail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        Log::channel('controller')->info('Affichage de la liste des utilisateurs avec rôle admin ou assistant');

        $users = User::whereIn('role', ['admin', 'assistant'])->paginate(5);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        Log::channel('controller')->info('Affichage du formulaire de création d\'utilisateur');
        return view('users.create');
    }

    public function sendInvite(Request $request)
    {
        Log::channel('controller')->info('Tentative d\'invitation d\'utilisateur', $request->all());

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'role'       => 'required|in:admin,assistant',
        ]);

        try {
            $token = Str::random(60);

            $user = User::create([
                'first_name'   => $request->first_name,
                'last_name'    => $request->last_name,
                'email'        => $request->email,
                'role'         => $request->role,
                'invite_token' => $token,
                'password'     => null,
            ]);

            Mail::to($user->email)->send(new UserInvitationMail($user));

            Log::channel('controller')->info('Invitation envoyée avec succès à l\'utilisateur', ['user_id' => $user->id]);

            return redirect()->route('users.index')->with('success', 'Invitation envoyée avec succès.');
        } catch (\Exception $e) {
            Log::channel('controller')->error('Erreur lors de l\'envoi d\'une invitation', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Erreur lors de l\'envoi de l\'invitation.']);
        }
    }

    public function edit(User $user)
    {
        Log::channel('controller')->info('Affichage du formulaire d\'édition d\'utilisateur', ['user_id' => $user->id]);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        Log::channel('controller')->info('Tentative de mise à jour d\'utilisateur', ['user_id' => $user->id]);

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,assistant',
        ]);

        try {
            $user->update($request->only('first_name', 'last_name', 'email', 'role'));

            Log::channel('controller')->info('Utilisateur mis à jour avec succès', ['user_id' => $user->id]);
            return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
        } catch (\Exception $e) {
            Log::channel('controller')->error('Erreur lors de la mise à jour de l\'utilisateur', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour.']);
        }
    }

    public function destroy(User $user)
    {
        Log::channel('controller')->info('Tentative de suppression d\'utilisateur', ['user_id' => $user->id]);

        try {
            $user->delete();

            Log::channel('controller')->info('Utilisateur supprimé avec succès', ['user_id' => $user->id]);
            return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la suppression de l\'utilisateur', ['user_id' => $user->id, 'error' => $th->getMessage()]);
            return redirect()->route('users.index')->withErrors(['error' => 'Erreur lors de la suppression.']);
        }
    }


    public function account(){
        $users = User::paginate(10);
        return view('users.account' ,compact('users'));
    }

    public function deleteAll()
{
    // 1. Supprimer les notes
    Note::truncate();

    // 2. Supprimer tous les utilisateurs sauf l'admin connecté
    User::where('id', '!=', auth()->id())
        ->where('role', '!=', 'admin')
        ->delete();

    return redirect()->route('users.account')
        ->with('success', 'Tous les comptes et les notes ont été supprimés.');
}
}
