<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\ProjetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::get('/apropos', function () {
    return view('apropos');
})->name('apropos');


// Routes publiques pour les Compétences et Projets (Listes)
Route::get('/competences', [CompetenceController::class, 'index'])->name('competences.index');
Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Compétences (Gestion Admin)
    Route::get('/competences/ajouter', [CompetenceController::class, 'ajouter'])->name('competences.ajouter');
    Route::post('/competences', [CompetenceController::class, 'enregistrer'])->name('competences.enregistrer');
    Route::get('/competences/{competence}/modifier', [CompetenceController::class, 'modifier'])->name('competences.modifier');
    Route::put('/competences/{competence}', [CompetenceController::class, 'mettreAJour'])->name('competences.mettreAJour');
    Route::delete('/competences/{competence}', [CompetenceController::class, 'supprimer'])->name('competences.supprimer');

    // Projets (Gestion Admin)
    Route::get('/projets/ajouter', [ProjetController::class, 'ajouter'])->name('projets.ajouter');
    Route::post('/projets', [ProjetController::class, 'enregistrer'])->name('projets.enregistrer');
    Route::get('/projets/{projet}/modifier', [ProjetController::class, 'modifier'])->name('projets.modifier');
    Route::put('/projets/{projet}', [ProjetController::class, 'mettreAJour'])->name('projets.mettreAJour');
    Route::delete('/projets/{projet}', [ProjetController::class, 'supprimer'])->name('projets.supprimer');
});

// Routes publiques pour l'affichage détaillé (Placées après pour éviter les conflits avec /ajouter)
Route::get('/competences/{competence}', [CompetenceController::class, 'afficher'])->name('competences.afficher');
Route::get('/projets/{projet}', [ProjetController::class, 'afficher'])->name('projets.afficher');

require __DIR__.'/auth.php';
