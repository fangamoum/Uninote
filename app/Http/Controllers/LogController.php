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
                if (preg_match('/^\[(.*?)\] (\w+)\.(\w+): (.*)/i', $line, $matches)) {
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
                    if ($currentEntry) {
                        $currentEntry['message'] .= "\n" . $line;
                    }
                }
            }

            if ($currentEntry) {
                $logs->push($currentEntry);
            }
        }

        // Regrouper les logs par niveau
        $levels = ['info', 'debug', 'warning', 'error'];
        $logsByLevel = [];

        foreach ($levels as $level) {
            $filtered = $logs->filter(fn($log) => $log['level'] === $level)->values();
            $paginated = new LengthAwarePaginator(
                $filtered->forPage(LengthAwarePaginator::resolveCurrentPage($level), 10),
                $filtered->count(),
                10,
                LengthAwarePaginator::resolveCurrentPage($level),
                ['pageName' => $level, 'path' => url()->current()]
            );

            $logsByLevel[$level] = $paginated;
        }

        return view('Logs.index', ['logsByLevel' => $logsByLevel]);
    }

    public function clear()
    {
        $files = File::files(storage_path('logs'));

        foreach ($files as $file) {
            File::delete($file);
        }

        return redirect()->route('logs.index')->with('success', 'Les logs ont été vidés avec succès.');
    }
}
