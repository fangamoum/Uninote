<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\User;
use App\Models\Module;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class NotesController extends Controller
{
       public function index(Request $request)
    {
        Log::channel('controller')->info('Affichage de la liste des notes', ['module_id' => $request->input('module_id'), 'level' => $request->input('level')]);

        $moduleId = $request->input('module_id');  // optionnel
        $level = $request->input('level');         // optionnel

        $modules = Module::all();
        $levels = User::whereNotNull('level')
                  ->where('level', '!=', '')
                  ->distinct()
                  ->pluck('level');

        $query = Note::with(['user', 'module', 'professeur']);

        if ($moduleId) {
            $query->where('module_id', $moduleId);
        }

        if ($level) {
            $query->whereHas('user', function ($q) use ($level) {
                $q->where('level', $level);
            });
        }

        $notes = $query->paginate(8)->appends([
            'module_id' => $moduleId,
            'level' => $level,
        ]);

        return view('notes.index', compact('modules', 'levels', 'notes', 'moduleId', 'level'));
    }
    // Formulaire pour noter un étudiant
    public function create()
    {
        Log::channel('controller')->info('Affichage du formulaire de création de note');

        $students = User::where('role', 'student')->get();
        $modules = Module::all();
        // plus de professeurs nécessaires
        return view('notes.create', compact('students', 'modules'));
    }

    // Stocker une nouvelle note
    public function store(Request $request)
    {
        Log::channel('controller')->info('Tentative d\'ajout d\'une nouvelle note', $request->all());

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            // suppression de professor_id
            'note_ct' => 'required|numeric|min:0|max:20',
            'note_ex' => 'required|numeric|min:0|max:20',
        ]);

        try {
            $module = Module::findOrFail($request->module_id);

            $note_element = $module->coef_ct * $request->note_ct + $module->coef_ex * $request->note_ex;

            Note::create([
                'user_id' => $request->user_id,
                'module_id' => $request->module_id,
                // suppression de professor_id
                'note_ct' => $request->note_ct,
                'note_ex' => $request->note_ex,
                'note_element' => $note_element,
            ]);

            Log::channel('controller')->info('Note ajoutée avec succès', [
                'user_id' => $request->user_id,
                'module_id' => $request->module_id,
            ]);

            return redirect()->route('notes.index')->with('success', 'Note ajoutée avec succès.');

        } catch (\Exception $e) {
            Log::channel('controller')->error('Erreur lors de l\'ajout d\'une note', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Erreur lors de l\'ajout de la note.']);
        }
    }

    // Formulaire d'édition d'une note
    public function edit($id)
    {
        Log::channel('controller')->info('Affichage du formulaire d\'édition de note', ['note_id' => $id]);

        $note = Note::findOrFail($id);
        $students = User::where('role', 'student')->get();
        $modules = Module::all();
        // suppression de la récupération des professeurs

        return view('notes.edit', compact('note', 'students', 'modules'));
    }

    // Mise à jour de la note
    public function update(Request $request, $id)
    {
        Log::channel('controller')->info('Tentative de mise à jour d\'une note', ['note_id' => $id] + $request->all());

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            // suppression de professor_id
            'note_ct' => 'required|numeric|min:0|max:20',
            'note_ex' => 'required|numeric|min:0|max:20',
        ]);

        try {
            $note = Note::findOrFail($id);
            $module = Module::findOrFail($request->module_id);
            $note_element = $request->note_ct * $module->coef_ct + $request->note_ex * $module->coef_ex;

            $note->update([
                'user_id' => $request->user_id,
                'module_id' => $request->module_id,
                // suppression de professor_id
                'note_ct' => $request->note_ct,
                'note_ex' => $request->note_ex,
                'note_element' => $note_element,
            ]);

            Log::channel('controller')->info('Note mise à jour avec succès', ['note_id' => $id]);

            $user = User::find($request->user_id);
            $level = $user->level ?? null;

            return redirect()->route('notes.index', [
                'module_id' => $request->module_id,
                'level' => $level
            ])->with('success', 'Note mise à jour avec succès.');

        } catch (\Exception $e) {
            Log::channel('controller')->error('Erreur lors de la mise à jour d\'une note', ['note_id' => $id, 'error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour de la note.']);
        }
    }

    // Suppression d'une note
    public function destroy($id)
    {
        Log::channel('controller')->info('Tentative de suppression d\'une note', ['note_id' => $id]);

        try {
            $note = Note::findOrFail($id);
            $moduleId = $note->module_id;
            $level = $note->user->level ?? null;

            $note->delete();

            Log::channel('controller')->info('Note supprimée avec succès', ['note_id' => $id]);

            return redirect()->route('notes.index', [
                'module_id' => $moduleId,
                'level' => $level
            ])->with('success', 'Note supprimée avec succès.');

        } catch (\Throwable $th) {
            Log::channel('controller')->error('Erreur lors de la suppression d\'une note', ['note_id' => $id, 'error' => $th->getMessage()]);
            return redirect()->route('notes.index')->withErrors(['error' => 'Erreur lors de la suppression de la note.']);
        }
    }

    public function exportNotesByModuleAndLevel($moduleId, $level)
    {
        Log::channel('controller')->info('Export CSV des notes', ['module_id' => $moduleId, 'level' => $level]);

        $notes = Note::with(['user', 'module'])  // suppression prof
            ->where('module_id', $moduleId)
            ->whereHas('user', function ($query) use ($level) {
                $query->where('level', $level);
            })
            ->get();

        $filename = "notes_module_{$moduleId}_niveau_{$level}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($notes) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Niveau', 'Code Module', 'Nom Module', 'Coef CT', 'Coef EX',
                'Code Étudiant', 'Nom', 'Prénom', 'Note CT', 'Note EX', 'Note Élément'
            ]);

            foreach ($notes as $note) {
                fputcsv($file, [
                    $note->user->level ?? '',
                    $note->module->module_code ?? '',
                    $note->module->module_name ?? '',
                    $note->module->coef_ct ?? '',
                    $note->module->coef_ex ?? '',
                    $note->user->student_code ?? '',
                    $note->user->last_name ?? '',
                    $note->user->first_name ?? '',
                    $note->note_ct ?? '',
                    $note->note_ex ?? '',
                    $note->note_element ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function downloadNotesPDF($moduleId, $level)
    {
        Log::channel('controller')->info('Export PDF des notes', ['module_id' => $moduleId, 'level' => $level]);

        $notes = Note::where('module_id', $moduleId)
                     ->whereHas('user', function ($query) use ($level) {
                         $query->where('level', $level);
                     })
                     ->with(['user', 'module']) // plus prof
                     ->get();

        $module = Module::findOrFail($moduleId);

        $pdf = Pdf::loadView('notes.print', [
            'notes' => $notes,
            'module' => $module,
            'level' => $level,
        ]);

        return $pdf->download("notes_{$module->module_name}_niveau_{$level}.pdf");
    }
}
