<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use App\Http\Requests\ProfesseurRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProfesseurController extends Controller
{
    public function index()
    {
        Log::channel('controller')->info('Affichage de la liste des professeurs');

        $professeurs = Professeur::paginate(4);
        return view('professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        Log::channel('controller')->info('Affichage du formulaire de création d\'un professeur');

        return view('professeurs.create');
    }

    public function store(ProfesseurRequest $request)
    {
        Log::channel('controller')->info('Tentative d\'ajout d\'un professeur', $request->validated());

        try {
            Professeur::create($request->validated());

            Log::channel('controller')->info('Professeur ajouté avec succès');
            return redirect()->route('professeurs.index')->with('success', 'Professeur ajouté avec succès.');
        } catch (\Exception $e) {
            Log::channel('controller')->error('Erreur lors de l\'ajout d\'un professeur', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Erreur lors de l\'ajout du professeur.']);
        }
    }

    public function edit(Professeur $professeur)
    {
        Log::channel('controller')->info('Affichage du formulaire d\'édition de professeur', ['professeur_id' => $professeur->id]);

        return view('professeurs.edit', compact('professeur'));
    }

    public function update(ProfesseurRequest $request, Professeur $professeur)
    {
        Log::channel('controller')->info('Tentative de mise à jour d\'un professeur', ['professeur_id' => $professeur->id] + $request->validated());

        try {
            $professeur->update($request->validated());

            Log::channel('controller')->info('Professeur mis à jour avec succès', ['professeur_id' => $professeur->id]);
            return redirect()->route('professeurs.index')->with('success', 'Professeur modifié avec succès.');
        } catch (\Exception $e) {
            Log::channel('controller')->error('Erreur lors de la mise à jour du professeur', ['professeur_id' => $professeur->id, 'error' => $e->getMessage()]);
            return back()->with('error' , 'Erreur lors de la mise à jour du professeur.');
        }
    }

    public function delete(Professeur $professeur)
    {
        Log::channel('controller')->info('Tentative de suppression d\'un professeur', ['professeur_id' => $professeur->id]);

        try {
            // Vérifier s'il y a des modules associés à ce professeur
            if ($professeur->modules()->exists()) {
                Log::channel('controller')->warning('Suppression refusée : professeur lié à des modules', ['professeur_id' => $professeur->id]);
                return redirect()->route('professeurs.index')->with('error', 'Impossible de supprimer ce professeur car il est lié à des modules.');
            }

            $professeur->delete();

            Log::channel('controller')->info('Professeur supprimé avec succès', ['professeur_id' => $professeur->id]);
            return redirect()->route('professeurs.index')->with('success', 'Professeur supprimé avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la suppression d\'un professeur', ['professeur_id' => $professeur->id, 'error' => $th->getMessage()]);
            return redirect()->route('professeurs.index')->with('error' , 'Erreur lors de la suppression du professeur.');
        }
    }
}
