<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuleRequest;
use App\Models\Module;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ModuleController extends Controller
{
    // Liste des modules
    public function index()
    {
        try {
            $modules = Module::with('professeur')->paginate(3);
            Log::channel('controller')->info('Affichage de la liste des modules', ['count' => $modules->total()]);
            return view('modules.index', compact('modules'));
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de l\'affichage des modules', [
                'exception' => $th->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors du chargement des modules.');
        }
    }

    // Formulaire création
    public function create()
    {
        try {
            $professeurs = Professeur::all(); // Récupère tous les professeurs
            Log::channel('controller')->info('Affichage du formulaire de création de module');
            return view('modules.create', compact('professeurs'));
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de l\'affichage du formulaire de création de module', [
                'exception' => $th->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors de l\'affichage du formulaire.');
        }
    }

    // Enregistrer nouveau module
    public function store(ModuleRequest $request)
    {
        try {
            $data = $request->validated();
            $data['module_code'] = Module::generateModuleCode($data['module_name']);

            $module = Module::create($data);

            Log::channel('controller')->info('Module créé avec succès', [
                'module_id' => $module->id,
                'module_name' => $module->module_name,
                'module_code' => $module->module_code,
            ]);

            return redirect()->route('module.index')->with('success', 'Module créé avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la création du module', [
                'exception' => $th->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors de la création du module.');
        }
    }

    // Formulaire édition
    public function edit(Module $module)
    {
        try {
            Log::channel('controller')->info('Affichage du formulaire d\'édition de module', [
                'module_id' => $module->id,
            ]);

            return view('modules.edit', compact('module'));
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de l\'affichage du formulaire d\'édition', [
                'module_id' => $module->id,
                'exception' => $th->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors de l\'affichage du formulaire.');
        }
    }

    // Mettre à jour module
    public function update(Request $request, Module $module)
    {
        try {
            $data = $request->validate([
                'module_name' => 'required',
                'coef_ct' => 'required|numeric',
                'coef_ex' => 'required|numeric',
            ]);

            $ancienNom = $module->module_name;

            if ($data['module_name'] !== $ancienNom) {
                $data['module_code'] = Module::generateModuleCode($data['module_name']);
            } else {
                $data['module_code'] = $module->module_code;
            }

            $module->update($data);

            Log::channel('controller')->info('Module mis à jour avec succès', [
                'module_id' => $module->id,
                'ancien_nom' => $ancienNom,
                'nouveau_nom' => $data['module_name'],
            ]);

            return redirect()->route('module.index')->with('success', 'Module mis à jour avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la mise à jour du module', [
                'module_id' => $module->id,
                'exception' => $th->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour du module.');
        }
    }

    // Supprimer module
    public function delete(Module $module)
    {
        try {
            // Bloquer la suppression si des notes sont liées
            if ($module->notes()->exists()) {
                Log::channel('controller')->warning('Tentative de suppression d\'un module avec notes associées', [
                    'module_id' => $module->id,
                    'module_name' => $module->module_name,
                ]);
                return redirect()->route('module.index')->with('error', 'Impossible de supprimer ce module car des notes y sont associées.');
            }

            $moduleId = $module->id;
            $moduleNom = $module->module_name;
            $module->delete();

            Log::channel('controller')->warning('Module supprimé', [
                'module_id' => $moduleId,
                'module_name' => $moduleNom,
            ]);

            return redirect()->route('module.index')->with('success', 'Module supprimé avec succès.');
        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la suppression du module', [
                'module_id' => $module->id,
                'error' => $th->getMessage(),
            ]);

            return redirect()->route('module.index')->with('error', 'Erreur lors de la suppression.');
        }
    }
}
