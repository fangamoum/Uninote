<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Module;
use App\Models\Note;
use App\Models\professeur;
use Carbon\Carbon;
use DB;

class AppController extends Controller
{
    public function dashbord()
    {
        Log::channel('controller')->info('Visualisation du tableau de bord');

        $total_etudiant  = User::where('role', 'student')->count();
        $total_professeur  = professeur::count();
        $total_assistant = User::where('role', 'assistant')->count();
        $total_admin     = User::where('role', 'admin')->count();
        $total_module    = Module::count();
        $etudiants       = User::where('role', 'student')->latest()->paginate(5);

        // Inscriptions par mois (6 derniers mois)
        $mois = [];
        $inscriptions = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $mois[] = $date->format('M');
            $count = User::where('role', 'student')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $inscriptions[] = $count;
        }

        // Répartition des notes (0-5, 6-10, 11-15, 16-20)
        $notes_labels = ['0-5', '6-10', '11-15', '16-20'];
        $notes_data = [
    Note::whereBetween('note_element', [0, 5])->count(),
    Note::whereBetween('note_element', [6, 10])->count(),
    Note::whereBetween('note_element', [11, 15])->count(),
    Note::whereBetween('note_element', [16, 20])->count(),
];


        Log::channel('controller')->info("Inscriptions mensuelles : " . json_encode($inscriptions));
        Log::channel('controller')->info("Répartition des notes : " . json_encode($notes_data));

        return view('dashbord', compact(
            'total_etudiant',
            'total_assistant',
            'total_professeur',
            'total_admin',
            'total_module',
            'etudiants',
            'mois',
            'inscriptions',
            'notes_labels',
            'notes_data',
        ));
    }

    public function accueil_etudiant()
    {
        Log::channel('controller')->info('Visualisation de la page d\'accueil étudiant');
        return view('accueil');
    }
}
