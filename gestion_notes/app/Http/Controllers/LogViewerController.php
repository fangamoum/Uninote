<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Rap2hpoutre\LaravelLogViewer\LaravelLogViewer;

class LogViewerController extends Controller
{
    protected $logViewer;

    public function __construct()
    {
        $this->logViewer = new LaravelLogViewer();
    }

    public function index(Request $request)
    {
        // dossier stockage logs
        $storage_path = storage_path('logs');

        // dossier actuel et fichier actuel via query params (chiffrés)
        $folder = $request->get('f') ? decrypt($request->get('f')) : null;
        $file = $request->get('l') ? decrypt($request->get('l')) : null;

        // charger logs
        $this->logViewer->setFolder($folder);

        // obtenir fichiers et dossiers
        $folders = $this->logViewer->getFolders();
        $files = $this->logViewer->getFiles();

        // choisir fichier courant
        if (!$file && count($files) > 0) {
            $file = $files[0];
        }

        $this->logViewer->setFile($file);

        // obtenir logs du fichier sélectionné
        $logs = $this->logViewer->all();

        // standard format (pour ordre colonne)
       $standardFormat = $this->logViewer->isStandardFormat();

        return view('logviewer.index', compact(
            'folders', 'files', 'logs', 'standardFormat',
            'file', 'folder'
        ));
    }
}
