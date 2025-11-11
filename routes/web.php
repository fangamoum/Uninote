<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\NoteImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\EtudiantNotesController;
use App\Http\Controllers\LogController;

use App\Http\Middleware\RoleMiddleware;

// Routes publiques (login, register)
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/', [AuthController::class, 'handlogin'])->name('handlogin');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'storeregister'])->name('storeregister');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/form/{token}', [InvitationController::class, 'showForm'])->name('invitation.form');
Route::post('/form/{token}', [InvitationController::class, 'submitForm'])->name('invitation.submit');


Route::middleware('auth')->group(function () {

    // Dashboard accessible à tous les utilisateurs authentifiés
    Route::get('/dashbord', [AppController::class, 'dashbord'])->name('dashbord');

    // Profil accessible à tous
    Route::prefix('profile')->group(function(){
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/update', [ProfileController::class, 'update'])->name('profile.update');
    });

    // Routes accessibles aux ADMIN et ASSISTANT (même droits sauf config + logs)
    Route::middleware(RoleMiddleware::class . ':admin,assistant')->prefix('gestion')->group(function () {

        // Gestion des étudiants
        Route::prefix('etudiant')->group(function () {
            Route::get('/accueil_etudiant', [AppController::class, 'accueil_etudiant'])->name('accueil_etudiant');
            Route::get('/index', [EtudiantController::class, 'index'])->name('etudiant.index');
            Route::get('/create', [EtudiantController::class, 'create'])->name('etudiant.create');
            Route::post('/store', [EtudiantController::class, 'store'])->name('etudiant.store');
            Route::get('/edit/{user}', [EtudiantController::class, 'edit'])->name('etudiant.edit');
            Route::put('/{user}', [EtudiantController::class, 'update'])->name('etudiant.update');
            Route::delete('/delete/{user}', [EtudiantController::class, 'delete'])->name('etudiant.delete');
        });

        // Gestion des modules
        Route::prefix('modules')->group(function () {
            Route::get('/index', [ModuleController::class, 'index'])->name('module.index');
            Route::get('/create', [ModuleController::class, 'create'])->name('module.create');
            Route::post('/store', [ModuleController::class, 'store'])->name('module.store');
            Route::get('/edit/{module}', [ModuleController::class, 'edit'])->name('module.edit');
            Route::put('/{module}', [ModuleController::class, 'update'])->name('module.update');
            Route::delete('/delete/{module}', [ModuleController::class, 'delete'])->name('module.delete');
        });

        // Gestion des professeurs
        Route::prefix('professeurs')->group(function () {
            Route::get('/index', [ProfesseurController::class, 'index'])->name('professeurs.index');
            Route::get('/create', [ProfesseurController::class, 'create'])->name('professeurs.create');
            Route::post('/store', [ProfesseurController::class, 'store'])->name('professeurs.store');
            Route::get('/edit/{professeur}', [ProfesseurController::class, 'edit'])->name('professeurs.edit');
            Route::put('/{professeur}', [ProfesseurController::class, 'update'])->name('professeurs.update');
            Route::delete('/delete/{professeur}', [ProfesseurController::class, 'delete'])->name('professeurs.delete');
        });

        // Gestion des notes
        Route::prefix('notes')->group(function () {
            Route::get('/index', [NotesController::class, 'index'])->name('notes.index');
            Route::get('/create', [NotesController::class, 'create'])->name('notes.create');
            Route::post('/store', [NotesController::class, 'store'])->name('notes.store');
            Route::get('/edit/{id}', [NotesController::class, 'edit'])->name('notes.edit');
            Route::put('/update/{id}', [NotesController::class, 'update'])->name('notes.update');
            Route::delete('/destroy/{id}', [NotesController::class, 'destroy'])->name('notes.destroy');
            Route::get('/import', [NoteImportController::class, 'index'])->name('notes.import');
            Route::post('/import', [NoteImportController::class, 'store'])->name('notes.import.store');
            Route::get('/module/{moduleId}/niveau/{level}/export', [NotesController::class, 'exportNotesByModuleAndLevel'])->name('notes.module.level.export');
            Route::get('/module/{moduleId}/niveau/{level}/download', [NotesController::class, 'downloadNotesPDF'])->name('notes.module.level.download');
        });

    });

    // Routes accessibles uniquement à l'ADMIN (configuration + logs)
    Route::middleware(RoleMiddleware::class . ':admin')->prefix('admin')->group(function () {

        // Gestion des utilisateurs (admins, assistants)
        Route::prefix('users')->group(function () {
            Route::get('/index', [UserController::class, 'index'])->name('users.index');
            Route::get('/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/sendInvite', [UserController::class, 'sendInvite'])->name('sendInvite');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy');

            Route::get('/account', [UserController::class, 'account'])->name('users.account');
            Route::post('/deleteAll', [UserController::class, 'deleteAll'])->name('delete-all');
        });

        // Accès aux logs
        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
        Route::post('/clear', [LogController::class, 'clear'])->name('logs.clear');
    });

    Route::middleware(['auth', RoleMiddleware::class . ':student'])->group(function(){
        Route::get('/accueil', [AppController::class, 'accueil_etudiant'])->name('accueil');
        Route::prefix('etudiants.notes')->group(function(){
            Route::get('/index',[EtudiantNotesController::class, 'index'])->name('etudiant.notes.index');
            Route::get('/download', [EtudiantNotesController::class, 'download'])->name('etudiant.notes.download');
        });

    });

});
