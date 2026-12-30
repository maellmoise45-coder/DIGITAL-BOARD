<?php

use App\Http\Controllers\AbonnementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ValidationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes du babillard virtuel IAI Yaounde
|--------------------------------------------------------------------------
| Chaque route correspond a un cas d'utilisation du rapport (UC01 a UC15).
*/

/* UC03, UC04 : consulter et rechercher les annonces (ouvert a tous). */
Route::get('/', [AnnonceController::class, 'index']);
Route::get('/installation', fn () => view('installation'))->name('installation');
Route::get('/annonce/{id}', [AnnonceController::class, 'show'])->whereNumber('id');
Route::get('/archives', [AnnonceController::class, 'archives'])->name('archives');
Route::get('/telecharger/{id}', [AnnonceController::class, 'telecharger'])->whereNumber('id');
Route::get('/voir/{id}', [AnnonceController::class, 'voir'])->whereNumber('id');

/* Sonnerie : derniere annonce visible (JSON appele par le gabarit). */
Route::get('/notifications/nouvelles', [AnnonceController::class, 'nouvelles']);

/* UC01 : activation d'un compte. */
Route::get('/activation', [AuthController::class, 'activationFormulaire'])->name('activation');
Route::post('/activation/envoyer-code', [AuthController::class, 'activationEnvoyerCode']);
Route::get('/activation/code', [AuthController::class, 'activationCode']);
Route::post('/activation/verifier', [AuthController::class, 'activationVerifier']);
Route::post('/activation/renvoyer', [AuthController::class, 'activationRenvoyer']);
Route::get('/activation/mot-de-passe', [AuthController::class, 'activationMotDePasse']);
Route::post('/activation/finaliser', [AuthController::class, 'activationFinaliser']);

/* UC02 : connexion / deconnexion. */
Route::get('/connexion', [AuthController::class, 'connexionFormulaire'])->name('connexion');
Route::post('/connexion', [AuthController::class, 'connexion']);
Route::post('/deconnexion', [AuthController::class, 'deconnexion'])->middleware('auth')->name('deconnexion');

Route::middleware('auth')->group(function () {
    /* UC07, UC14, UC15 : rediger, cibler, attacher. */
    $auteurs = 'role:administrateur,enseignant,president,super_admin';
    /* Personnel uniquement : l'etudiant n'a aucune interaction (consultation,
       telechargement, notifications — c'est tout). */
    $personnel = 'role:administrateur,enseignant,president,super_admin';
    Route::get('/annonces/nouvelle', [AnnonceController::class, 'create'])->middleware($auteurs);
    Route::post('/annonces', [AnnonceController::class, 'store'])->middleware($auteurs);
    Route::get('/mes-annonces', [AnnonceController::class, 'mes'])->name('mes-annonces')->middleware($personnel);

    /* Ranger / remettre une annonce (archives du babillard). */
    Route::post('/annonces/{id}/archiver', [AnnonceController::class, 'archiver'])->whereNumber('id');
    Route::post('/annonces/{id}/desarchiver', [AnnonceController::class, 'desarchiver'])->whereNumber('id');

    /* UC08 : soumettre a validation. */
    Route::post('/annonces/{id}/soumettre', [ValidationController::class, 'soumettre'])->whereNumber('id');

    /* UC09 : valider ou rejeter. */
    Route::get('/validation', [ValidationController::class, 'aValider'])->middleware('role:administrateur,super_admin');
    Route::post('/validation/{id}/valider', [ValidationController::class, 'valider'])->whereNumber('id')->middleware('role:administrateur,super_admin');
    Route::post('/validation/{id}/rejeter', [ValidationController::class, 'rejeter'])->whereNumber('id')->middleware('role:administrateur,super_admin');

    /* Etape 8 : plus aucune messagerie entre comptes (UC06 retire). */

    /* Etape 11 : notifications — liste des communiques, lecture, preference. */
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/lue', [NotificationController::class, 'marquerLue'])->whereNumber('id');
    Route::post('/notifications/tout-lu', [NotificationController::class, 'toutLue']);
    Route::post('/notifications/preference', [NotificationController::class, 'preference']);

    /* Notifications push : abonnement du navigateur (fonction type messagerie). */
    Route::get('/notifications/etat', [AbonnementController::class, 'etat']);
    Route::post('/notifications/abonnement', [AbonnementController::class, 'enregistrer']);
    Route::delete('/notifications/abonnement', [AbonnementController::class, 'supprimer']);

    /* UC12, UC13 : administration. */
    Route::get('/admin/import', [AdminController::class, 'importFormulaire'])->middleware('role:super_admin');
    Route::post('/admin/import', [AdminController::class, 'importer'])->middleware('role:super_admin');
    Route::post('/admin/import/confirmer', [AdminController::class, 'importerConfirmer'])->middleware('role:super_admin');
    Route::get('/admin/comptes', [AdminController::class, 'comptes'])->middleware('role:super_admin');
    Route::post('/admin/comptes/{id}', [AdminController::class, 'majCompte'])->whereNumber('id')->middleware('role:super_admin');
});
