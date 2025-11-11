<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Note;
use App\Models\Module;
use App\Models\User;

class EtudiantNotesController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();
        Log::channel('controller')->info("Consultation des notes par l'étudiant : {$student->id} - {$student->first_name} {$student->last_name}");

        $modules = Module::whereHas('notes', function ($query) use ($student) {
            $query->where('user_id', $student->id);
        })->get();

        $selectedModuleId = $request->input('module_id');
        $notes = collect(); // Collection vide par défaut

        if ($selectedModuleId) {
            $notes = Note::where('user_id', $student->id)
                        ->where('module_id', $selectedModuleId)
                        ->with('module')
                        ->get();

            Log::channel('controller')->info("Notes récupérées pour le module ID: {$selectedModuleId} pour l'étudiant ID: {$student->id}");
        } else {
            Log::channel('controller')->info("Aucun module sélectionné pour l'étudiant ID: {$student->id}");
        }

        return view('etudiants.notes.index', compact('student', 'modules', 'selectedModuleId', 'notes'));
    }

    public function download(Request $request)
    {
        $student = Auth::user();
        Log::channel('controller')->info("Téléchargement du relevé de notes demandé par l'étudiant : {$student->id}");

        if ($student->role !== 'student') {
            Log::warning("Accès refusé au téléchargement des notes pour l'utilisateur ID: {$student->id} (rôle : {$student->role})");
            return redirect()->back()->with('error', 'Accès non autorisé.');
        }

        $notes = Note::where('user_id', $student->id)->with('module')->get();

        if ($notes->isEmpty()) {
            Log::warning("Aucune note trouvée pour l'étudiant ID: {$student->id}");
            return redirect()->back()->with('error', 'Aucune note disponible.');
        }

        $total = 0;
        $count = 0;
        $modulesFinal = [];

        foreach ($notes->groupBy('module.module_name') as $moduleName => $moduleNotes) {
            $note = $moduleNotes->first();
            $noteValue = $note->note_element;

            $modulesFinal[] = [
                'module_name' => $moduleName,
                'note' => $noteValue,
                'result' => $noteValue >= 10 ? 'V' : 'R'
            ];

            $total += $noteValue;
            $count++;
        }

        $moyenneGenerale = $count > 0 ? round($total / $count, 2) : 0;
        $decision = $moyenneGenerale >= 10 ? 'Semestre validé' : 'Semestre non validé';

        Log::channel('controller')->info("Moyenne calculée : {$moyenneGenerale} - Décision : {$decision} - Étudiant ID: {$student->id}");

        $level = $student->level;

        try {
            $pdf = Pdf::loadView('etudiants.notes.pdf', [
                'student' => $student,
                'level' => $level,
                'modulesFinal' => $modulesFinal,
                'moyenneGenerale' => $moyenneGenerale,
                'decision' => $decision,
            ]);

            Log::channel('controller')->info("PDF généré avec succès pour l'étudiant ID: {$student->id}");

            return $pdf->download("releve_notes_{$student->id}.pdf");
        } catch (\Exception $e) {
            Log::error("Erreur lors de la génération du PDF pour l'étudiant ID: {$student->id} - Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la génération du PDF.');
        }
    }
}
