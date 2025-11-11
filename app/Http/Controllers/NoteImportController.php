<?php
namespace App\Http\Controllers;

use App\Http\Requests\ImportRequest;
use App\Models\User;
use App\Models\Note;
use App\Models\module;
use App\Models\Professeur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NoteImportController extends Controller
{
    public function index()
    {
        Log::channel('controller')->info('Affichage de la page d\'import des notes');
        return view('notes.import');
    }

public function store(ImportRequest $request)
{
    Log::channel('controller')->info('Début de l\'importation du fichier CSV');

    $file = $request->file('csv_file');

    if (!$file) {
        Log::channel('controller')->error('Aucun fichier CSV reçu dans la requête.');
        return back()->with('error', 'Aucun fichier CSV trouvé.');
    }

    $rows = array_map('str_getcsv', file($file));
    $header = array_map('trim', array_shift($rows));

    foreach ($rows as $index => $row) {
        $row = array_combine($header, $row);
        DB::beginTransaction();

        try {
            // 1. Créer ou trouver le professeur
            $professor = Professeur::firstOrCreate([
                'name' => $row['professor_name'],
            ]);

            // 2. Créer ou trouver le module, en liant le prof
            $module = module::updateOrCreate(
                ['module_code' => $row['module_code']],
                [
                    'module_name' => $row['module_name'],
                    'coef_ct' => (float)$row['Coef_Ct'],
                    'coef_ex' => (float)$row['Coef_Ex'],
                    'professor_id' => $professor->id,
                ]
            );

            // 3. Créer ou trouver l’étudiant
            $user = User::firstOrCreate(
                ['student_code' => $row['student_code']],
                [
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'email' => strtoupper($row['student_code']) . '@supmti.com',
                    'password' => Hash::make($row['student_code']),
                    'level' => $row['level'],
                    'role' => 'student',
                ]
            );

            // 4. Créer ou mettre à jour la note (sans professor_id ici)
            Note::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'module_id' => $module->id,
                ],
                [
                    'note_ct' => $row['note_ct'],
                    'note_ex' => $row['note_ex'],
                    'note_element' => $row['note_element'],
                ]
            );

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('controller')->error("Erreur ligne #" . ($index + 1) . " : " . $e->getMessage());
            return back()->with('error', 'Erreur ligne ' . ($index + 1) . ' : ' . $e->getMessage());
        }
    }

    Log::channel('controller')->info('Importation du fichier CSV terminée avec succès.');
    return back()->with('success', 'Importation réussie !');
}


}
