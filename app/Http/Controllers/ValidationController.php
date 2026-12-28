<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\User;
use App\Support\EnvoiPush;
use Illuminate\Http\Request;

/**
 * UC08 (soumettre), UC09 (valider ou rejeter), UC11 (designer un delegue).
 */
class ValidationController
{
    /** Liste des annonces en attente de decision. */
    public function aValider(Request $request)
    {
        $utilisateur = $request->user();

        if (! $utilisateur->peutValider() && ! $utilisateur->estAdmin()) {
            abort(403, 'Seul le représentant résident (ou son délégué) peut valider.');
        }

        $annonces = Annonce::whereIn('statut', ['soumise', 'rejettee'])
            ->with(['auteur', 'ciblages', 'pieces'])
            ->orderByDesc('soumise_le')
            ->get();

        $delegue = User::where('delegation_active', true)->where('delegue_de', $utilisateur->id)->first();

        return view('validation.index', [
            'annonces' => $annonces,
            'delegue' => $delegue,
            'peutValider' => $utilisateur->peutValider(),
        ]);
    }

    /** UC09 - Valider : l'annonce devient visible. */
    public function valider(Request $request, int $id)
    {
        $this->autoriserValidation($request);

        $annonce = Annonce::with('auteur')->findOrFail($id);

        if ($annonce->statut !== 'soumise') {
            return back()->withErrors(['statut' => 'Seule une annonce soumise peut être validée.']);
        }

        $annonce->update([
            'statut' => 'publiee',
            'valideur_id' => $request->user()->id,
            'motif_rejet' => null,
            'publiee_le' => now(),
            'traitee_le' => now(),
        ]);

        /* Notification push : les abonnes sont prevenus de la publication. */
        EnvoiPush::envoyer(
            'Annonce validée — DIGITAL-BOARD',
            $annonce->titre,
            url('/annonce/' . $annonce->id)
        );

        return back()->with('succes', 'Annonce « ' . $annonce->titre . ' » validée et publiée.');
    }

    /** UC09 - Rejeter : un motif est obligatoire, l'annonce retourne a l'auteur. */
    public function rejeter(Request $request, int $id)
    {
        $this->autoriserValidation($request);

        $donnees = $request->validate([
            'motif' => ['required', 'string', 'max:500'],
        ], [
            'motif.required' => 'Indiquez un motif de rejet.',
        ]);

        $annonce = Annonce::findOrFail($id);

        if ($annonce->statut !== 'soumise') {
            return back()->withErrors(['statut' => 'Seule une annonce soumise peut être rejetée.']);
        }

        $annonce->update([
            'statut' => 'rejettee',
            'valideur_id' => $request->user()->id,
            'motif_rejet' => $donnees['motif'],
            'traitee_le' => now(),
        ]);

        return back()->with('succes', 'Annonce rejetée : l\'auteur est prévenu.');
    }

    /** UC08 : l'auteur soumet son brouillon (ou re-soumet une annonce rejetee). */
    public function soumettre(Request $request, int $id)
    {
        $utilisateur = $request->user();
        $annonce = Annonce::findOrFail($id);

        if ($annonce->auteur_id !== $utilisateur->id && ! $utilisateur->estAdmin()) {
            abort(403, 'Vous ne pouvez soumettre que vos propres annonces.');
        }

        if (! in_array($annonce->statut, ['brouillon', 'rejettee'], true)) {
            return back()->withErrors(['statut' => 'Cette annonce n\'est pas en état d\'être soumise.']);
        }

        if (! $annonce->validationRequise() && $utilisateur->peutPublierDirectement()) {
            return back()->withErrors(['statut' => 'Cette catégorie peut être publiée directement (UC10).']);
        }

        $annonce->update([
            'statut' => 'soumise',
            'soumise_le' => now(),
            'motif_rejet' => null,
        ]);

        return back()->with('succes', 'Annonce soumise au représentant pour validation.');
    }

    /** UC11 : formulaire de delegation. */
    public function delegationFormulaire(Request $request)
    {
        $utilisateur = $request->user();

        if ($utilisateur->role !== 'representant') {
            abort(403, 'Seul le représentant résident peut désigner un délégué.');
        }

        $candidats = User::whereIn('role', ['daa', 'resp_niveau', 'president', 'delegue', 'admin'])
            ->where('actif', true)
            ->orderBy('nom')
            ->get();

        $delegueActuel = User::where('delegation_active', true)
            ->where('delegue_de', $utilisateur->id)
            ->first();

        return view('validation.delegation', [
            'candidats' => $candidats,
            'delegueActuel' => $delegueActuel,
        ]);
    }

    /** UC11 : activer ou retirer la delegation. */
    public function deleguer(Request $request)
    {
        $utilisateur = $request->user();

        if ($utilisateur->role !== 'representant') {
            abort(403, 'Seul le représentant résident peut désigner un délégué.');
        }

        $action = $request->input('action');

        if ($action === 'retirer') {
            User::where('delegue_de', $utilisateur->id)->update([
                'delegation_active' => false,
                'delegue_de' => null,
            ]);

            return back()->with('succes', 'Délégation retirée.');
        }

        $donnees = $request->validate([
            'delegue_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $cible = User::findOrFail($donnees['delegue_id']);

        if (! in_array($cible->role, ['daa', 'resp_niveau', 'president', 'delegue', 'admin'], true)) {
            return back()->withErrors(['delegue_id' => 'Ce rôle ne peut pas être délégué.']);
        }

        User::where('delegue_de', $utilisateur->id)->update([
            'delegation_active' => false,
            'delegue_de' => null,
        ]);

        $cible->update([
            'delegation_active' => true,
            'delegue_de' => $utilisateur->id,
        ]);

        return back()->with('succes', $cible->nomComplet() . ' peut désormais valider en votre absence.');
    }

    private function autoriserValidation(Request $request): void
    {
        $utilisateur = $request->user();

        if (! $utilisateur->peutValider() && ! $utilisateur->estAdmin()) {
            abort(403, 'Seul le représentant résident (ou son délégué) peut valider.');
        }
    }
}
