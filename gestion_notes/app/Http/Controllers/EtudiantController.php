<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\EtudiantRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class EtudiantController extends Controller
{
    public function index(){
        $etudiants = User::where('role', 'student')->latest()->paginate(6);
        Log::channel('controller')->info('Consultation de la liste des étudiants');
        return view('etudiants.index', compact('etudiants'));
    }

    public function create(){
        Log::channel('controller')->info('Affichage du formulaire de création d\'étudiant');
        return view('etudiants.create');
    }

    public function store(EtudiantRequest $request)
    {
        try {
            $firstLetterLastName = strtoupper(substr($request->last_name, 0, 1));
            $firstLetterFirstName = strtoupper(substr($request->first_name, 0, 1));
            $prefix = $firstLetterLastName . $firstLetterFirstName;

            $lastStudent = User::where('student_code', 'like', $prefix . '%')
                ->orderByDesc('student_code')
                ->first();

            $newNumber = $lastStudent ? ((int) substr($lastStudent->student_code, 2)) + 1 : 10;
            $studentCode = $prefix . $newNumber;
            $email = strtoupper($studentCode) . '@supmti.com';

            User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'student_code' => $studentCode,
                'email' => $email,
                'level' => $request->level,
                'role' => 'student',
                'password' => bcrypt($studentCode),
            ]);

            Log::channel('controller')->info('Étudiant ajouté', [
                'student_code' => $studentCode,
                'email' => $email,
                'level' => $request->level
            ]);

            return redirect()->route('etudiant.index')->with('success', 'Étudiant ajouté avec succès !');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de l\'ajout d\'un étudiant', [
                'exception' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Erreur lors de la création de l\'étudiant.');
        }
    }

    public function delete(User $user)
    {
        try {
            if ($user->role !== 'student') {
                Log::channel('controller')->warning('Tentative de suppression d\'un utilisateur non étudiant', ['user_id' => $user->id]);
                return redirect()->route('etudiant.index')->with('error', 'Utilisateur non autorisé à être supprimé.');
            }

            if ($user->notes()->exists()) {
                Log::channel('controller')->warning('Suppression refusée : étudiant avec notes', ['user_id' => $user->id]);
                return redirect()->route('etudiant.index')->with('error', 'Impossible de supprimer cet étudiant car il a des notes enregistrées.');
            }

            $user->delete();
            Log::channel('controller')->info('Étudiant supprimé', ['user_id' => $user->id]);

            return redirect()->route('etudiant.index')->with('success', 'Étudiant supprimé avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la suppression d\'un étudiant', [
                'user_id' => $user->id,
                'exception' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
            ]);
            return redirect()->route('etudiant.index')->with('error', 'Erreur lors de la suppression.');
        }
    }

    public function edit(User $user)
    {
        if ($user->role !== 'student') {
            Log::channel('controller')->warning('Tentative d\'édition d\'un utilisateur non étudiant', ['user_id' => $user->id]);
            abort(404);
        }

        Log::channel('controller')->info('Accès au formulaire d\'édition d\'un étudiant', ['user_id' => $user->id]);
        return view('etudiants.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'student') {
            Log::channel('controller')->warning('Tentative de mise à jour d\'un utilisateur non étudiant', ['user_id' => $user->id]);
            abort(404);
        }

        try {
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'level' => 'required|string|in:1ISI,2ISI,3ISI,1MGE,2MGE',
            ]);

            $user->first_name = $validatedData['first_name'];
            $user->last_name = $validatedData['last_name'];
            $user->level = $validatedData['level'];

            if (!empty($validatedData['email'])) {
                $user->email = $validatedData['email'];
            }

            $user->save();

            Log::channel('controller')->info('Étudiant mis à jour', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return redirect()->route('etudiant.index')->with('success', 'Étudiant modifié avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la mise à jour d\'un étudiant', [
                'user_id' => $user->id,
                'exception' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
            ]);
            return redirect()->route('etudiant.index')->with('error', 'Erreur lors de la mise à jour.');
        }
    }
}
