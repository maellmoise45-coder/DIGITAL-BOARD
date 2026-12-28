<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\User;
use App\Support\ImportEtudiants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * UC12 (importer la base des etudiants en Excel/CSV) et
 * UC13 (gerer les comptes et les roles).
 *
 * La lecture et la creation des comptes sont dans App\Support\ImportEtudiants,
 * utilisee aussi par la commande `php artisan etudiants:importer`.
 */
class AdminController
{
    /** Colonnes exigees par le rapport (annexe 1). */
    public const COLONNES = ImportEtudiants::COLONNES;

    /* ------------------------------------------------------------------ */
    /* UC12 - Importer la base des etudiants                               */
    /* ------------------------------------------------------------------ */

    public function importFormulaire()
    {
        return view('admin.import', [
            'colonnes' => self::COLONNES,
            'classes' => Classe::orderBy('niveau')->orderBy('nom')->get(),
        ]);
    }

    /** Etapes 1 a 3 : lecture du fichier et rapport de controle. */
    public function importer(Request $request)
    {
        $request->validate([
            'fichier' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:4096'],
        ], [
            'fichier.required' => 'Choisissez un fichier (Excel .xlsx ou CSV).',
            'fichier.mimes' => 'Le fichier doit être au format Excel (.xlsx) ou CSV.',
        ]);

        $analyse = ImportEtudiants::analyser($request->file('fichier')->getRealPath());

        if ($analyse['total'] === 0) {
            return back()->withErrors(['fichier' => $analyse['erreurs'][0]['message'] ?? 'Fichier vide ou illisible.']);
        }

        if (count($analyse['valides']) === 0 && count($analyse['erreurs']) === 1
            && str_starts_with($analyse['erreurs'][0]['message'], 'Colonnes manquantes')) {
            return back()->withErrors(['fichier' => $analyse['erreurs'][0]['message'] . ' Fichier refusé.']);
        }

        // Etape 3 : rapport de controle memorise jusqu'a la confirmation.
        $request->session()->put('import_lignes', $analyse['valides']);

        return view('admin.import_rapport', [
            'valides' => $analyse['valides'],
            'erreurs' => $analyse['erreurs'],
            'total' => $analyse['total'],
        ]);
    }

    /** Etape 4 : confirmation, creation des comptes inactifs + codes. */
    public function importerConfirmer(Request $request)
    {
        $lignes = $request->session()->pull('import_lignes');

        if (! is_array($lignes) || count($lignes) === 0) {
            return redirect('/admin/import')->withErrors(['fichier' => 'Aucune ligne à importer (session expirée).']);
        }

        $resultat = ImportEtudiants::creerComptes($lignes);

        $request->session()->forget('import_lignes');

        return view('admin.import_resultat', [
            'crees' => $resultat['crees'],
            'classesManquantes' => $resultat['classesManquantes'],
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* UC13 - Gerer les comptes et les roles                               */
    /* ------------------------------------------------------------------ */

    public function comptes(Request $request)
    {
        $requete = User::with('classe')->orderBy('nom')->orderBy('prenom');

        if ($request->filled('recherche')) {
            $mot = $request->input('recherche');
            $requete->where(function ($q) use ($mot) {
                $q->where('matricule', 'like', '%' . $mot . '%')
                    ->orWhere('nom', 'like', '%' . $mot . '%')
                    ->orWhere('prenom', 'like', '%' . $mot . '%')
                    ->orWhere('email', 'like', '%' . $mot . '%');
            });
        }

        if ($request->filled('role')) {
            $requete->where('role', $request->input('role'));
        }

        return view('admin.comptes', [
            'utilisateurs' => $requete->paginate(20)->withQueryString(),
            'roles' => User::ROLES,
            'filtres' => $request->only(['recherche', 'role']),
        ]);
    }

    /** Changement de role, activation, nouveau code, reinitialisation. */
    public function majCompte(Request $request, int $id)
    {
        $utilisateur = User::findOrFail($id);
        $action = $request->input('action');

        switch ($action) {
            case 'role':
                $donnees = $request->validate([
                    'role' => ['required', Rule::in(array_keys(User::ROLES))],
                ]);
                $utilisateur->update($donnees);
                $message = 'Rôle mis à jour : ' . User::ROLES[$donnees['role']] . '.';

                break;

            case 'activation':
                if ($utilisateur->actif) {
                    $utilisateur->update(['actif' => false]);
                    $message = 'Compte désactivé.';
                } else {
                    $code = strtoupper(Str::random(6));
                    $utilisateur->update([
                        'actif' => true,
                        'code_activation' => null,
                        'code_expire_le' => null,
                        'password' => $utilisateur->password ?? Hash::make('password123'),
                    ]);
                    $message = 'Compte activé. Mot de passe temporaire : password123';
                }

                break;

            case 'code':
                $code = strtoupper(Str::random(6));
                $utilisateur->update([
                    'code_activation' => $code,
                    'code_expire_le' => now()->addDays(7),
                    'actif' => false,
                ]);
                $message = 'Nouveau code d\'activation : ' . $code . ' (valable 7 jours, envoyé à ' . $utilisateur->email . ').';

                break;

            case 'motdepasse':
                $donnees = $request->validate([
                    'password' => ['required', 'string', 'min:8'],
                ]);
                $utilisateur->update(['password' => Hash::make($donnees['password'])]);
                $message = 'Mot de passe réinitialisé.';

                break;

            default:
                return back()->withErrors(['action' => 'Action inconnue.']);
        }

        return back()->with('succes', $message);
    }
}
