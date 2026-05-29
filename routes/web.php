<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CompteController;
use App\Http\Controllers\Admin\AbsenceAdminController;
use App\Http\Controllers\Admin\JustificationController;
use App\Http\Controllers\Admin\ReclamationController;
use App\Http\Controllers\Enseignant\AbsenceController;
use App\Http\Controllers\Enseignant\PermissionController;

// Page d'accueil → redirige vers login
Route::get('/', function () {
    return redirect('/login');
});

// Dashboard après login
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) return redirect('/admin/dashboard');
    if ($user->isEnseignant()) return redirect('/enseignant/dashboard');
    if ($user->isEtudiant()) return redirect('/etudiant/dashboard');
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// ─── ROUTES ADMIN ─────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Gestion des comptes
    Route::get('comptes', [CompteController::class, 'index'])->name('comptes.index');
    Route::get('comptes/creer', [CompteController::class, 'create'])->name('comptes.create');
    Route::get('comptes/rechercher-etudiant', [CompteController::class, 'rechercherEtudiant'])->name('comptes.rechercher-etudiant');
    Route::get('comptes/rechercher-enseignant', [CompteController::class, 'rechercherEnseignant'])->name('comptes.rechercher-enseignant');
    Route::post('comptes', [CompteController::class, 'store'])->name('comptes.store');
    Route::patch('comptes/{user}/toggle-enabled', [CompteController::class, 'toggleEnabled'])->name('comptes.toggle');
    Route::patch('comptes/{user}/reset-password', [CompteController::class, 'resetPassword'])->name('comptes.reset-password');
    Route::patch('comptes/{user}/change-role', [CompteController::class, 'changeRole'])->name('comptes.change-role');

    // Logs
    Route::get('logs/connexions', [CompteController::class, 'logsConnexions'])->name('logs.connexions');
    Route::get('logs/actions/{user}', [CompteController::class, 'logsActions'])->name('logs.actions');

    // Absences — routes fixes AVANT {absence}
    Route::get('absences', [AbsenceAdminController::class, 'index'])->name('absences.index');
    Route::get('absences/saisie', function () {
        return view('admin.absences.saisie-preview');
    })->name('absences.saisie');
    Route::get('absences/modules-by-niveau', function(\Illuminate\Http\Request $r) {
        return \App\Models\Module::where('niveau_id', $r->niveau_id)->get();
    })->name('absences.modules-by-niveau');
    Route::get('absences/saisie-preview', [AbsenceAdminController::class, 'saisiePreview'])->name('absences.saisie-preview');
    Route::post('absences/saisie-confirm', [AbsenceAdminController::class, 'saisieConfirm'])->name('absences.saisie-confirm');

    // {absence} en dernier
    Route::patch('absences/{absence}', [AbsenceAdminController::class, 'update'])->name('absences.update');
    Route::patch('absences/{absence}/annuler', [AbsenceAdminController::class, 'annuler'])->name('absences.annuler');

    // Justifications
    Route::get('justifications', [JustificationController::class, 'index'])->name('justifications.index');
    Route::patch('justifications/{justification}/traiter', [JustificationController::class, 'traiter'])->name('justifications.traiter');

    // Réclamations
    Route::get('reclamations', [ReclamationController::class, 'index'])->name('reclamations.index');
    Route::post('reclamations/{reclamation}/repondre', [ReclamationController::class, 'repondre'])->name('reclamations.repondre');
});

// ─── ROUTES ENSEIGNANT ────────────────────────────────────
Route::middleware(['auth', 'role:enseignant'])->prefix('enseignant')->name('enseignant.')->group(function () {

    Route::get('dashboard', function () {
        return view('enseignant.dashboard');
    })->name('dashboard');

    Route::get('absences/saisie', [AbsenceController::class, 'saisieForm'])->name('absences.saisie');
    Route::post('absences', [AbsenceController::class, 'store'])->name('absences.store');
    Route::patch('absences/{absence}/annuler', [AbsenceController::class, 'annuler'])->name('absences.annuler');
    Route::get('etudiants/fiche', [AbsenceController::class, 'ficheEtudiant'])->name('etudiants.fiche');
    Route::get('etudiants', function (\Illuminate\Http\Request $r) {
        return \App\Models\Etudiant::where('niveau_id', $r->niveau_id)->get();
    })->name('etudiants.list');
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::patch('permissions/{permission}/traiter', [PermissionController::class, 'traiter'])->name('permissions.traiter');
});

// ─── ROUTES ÉTUDIANT ─────────────────────────────────────
Route::middleware(['auth', 'role:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
    Route::get('dashboard', function () {
        return view('etudiant.dashboard');
    })->name('dashboard');
});

require __DIR__.'/auth.php';