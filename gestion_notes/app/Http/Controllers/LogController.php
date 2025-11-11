<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class LogController extends Controller
{
   public function index(Request $request)
{
    $logFile = storage_path('logs/controller.log');
    $logs = collect();

    if (file_exists($logFile)) {
        $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $currentEntry = null;

        foreach ($lines as $line) {
            // Détecte le début d'une nouvelle entrée (ligne qui commence par [date])
            if (preg_match('/^\[(.*?)\] (\w+)\.(\w+): (.*)/i', $line, $matches)) {
                // Si on avait déjà une entrée en cours, on la pousse avant d'en commencer une nouvelle
                if ($currentEntry) {
                    $logs->push($currentEntry);
                }

                $currentEntry = [
                    'date' => $matches[1],
                    'channel' => strtolower($matches[2]),
                    'level' => strtolower($matches[3]),
                    'message' => $matches[4],
                ];
            } else {
                // Ligne suivante d'une entrée multi-lignes => on concatène
                if ($currentEntry) {
                    $currentEntry['message'] .= "\n" . $line;
                }
            }
        }

        // N'oublie pas la dernière entrée
        if ($currentEntry) {
            $logs->push($currentEntry);
        }
    }

    // Filtrage par niveau (optionnel)
    $level = $request->get('level');
    if ($level) {
        $filteredLogs = $logs->filter(fn($log) => $log['level'] === strtolower($level));
    } else {
        $filteredLogs = $logs;
    }

    // Pagination
    $perPage = 10;
    $currentPage = LengthAwarePaginator::resolveCurrentPage();
    $paginatedLogs = new LengthAwarePaginator(
        $filteredLogs->forPage($currentPage, $perPage),
        $filteredLogs->count(),
        $perPage,
        $currentPage,
        ['path' => url()->current(), 'query' => ['level' => $level]]
    );

    return view('Logs.index', [
        'logs' => $paginatedLogs,
        'activeLevel' => $level
    ]);
}


    // Méthode qui vide les logs
    public function clear()
    {
        $files = File::files(storage_path('logs'));

      foreach ($files as $file) {
        File::delete($file);
    }

        return redirect()->route('logs.index')->with('success', 'Les logs ont été vidés avec succès.');
    }
}
