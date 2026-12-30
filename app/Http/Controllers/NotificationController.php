<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\AnnonceLue;
use Illuminate\Http\Request;

/**
 * Etape 11 : notifications.
 *
 *  - liste des communiques visibles (non lus d'abord) ;
 *  - marquer un communique (ou tous) comme lu -> badge vert ;
 *  - preference : notifications activables/desactivables a volonte.
 */
class NotificationController
{
    /** Page « Notifications » : les communiques non lus d'abord. */
    public function index(Request $request)
    {
        $utilisateur = $request->user();

        $lues = AnnonceLue::where('user_id', $utilisateur->id)->pluck('annonce_id');

        $annonces = Annonce::query()
            ->where('statut', 'publiee')
            ->nonArchivees()
            ->visiblesPour($utilisateur)
            ->with(['auteur', 'ciblages'])
            ->orderByDesc('publiee_le')
            ->limit(50)
            ->get();

        return view('notifications.index', [
            'annonces' => $annonces,
            'lues' => $lues,
            'nonLues' => $utilisateur->communiquesNonLues(),
            'actives' => (bool) $utilisateur->notifications_actives,
        ]);
    }

    /** Marquer un communique comme lu puis l'ouvrir. */
    public function marquerLue(Request $request, int $id)
    {
        $annonce = Annonce::findOrFail($id);
        $request->user()->marquerLue($annonce);

        return redirect('/annonce/' . $id);
    }

    /** Tout marquer comme lu (le badge vert revient a 0). */
    public function toutLue(Request $request)
    {
        $utilisateur = $request->user();

        $ids = Annonce::query()
            ->where('statut', 'publiee')
            ->nonArchivees()
            ->visiblesPour($utilisateur)
            ->pluck('id');

        $maintenant = now();
        $lignes = $ids->map(fn ($id) => [
            'user_id' => $utilisateur->id,
            'annonce_id' => $id,
            'lu_le' => $maintenant,
            'created_at' => $maintenant,
            'updated_at' => $maintenant,
        ])->all();

        if ($lignes !== []) {
            AnnonceLue::insertOrIgnore($lignes);
        }

        return back()->with('succes', 'Tous les communiqués sont marqués comme lus.');
    }

    /** Preference : activer/desactiver les notifications a volonte. */
    public function preference(Request $request)
    {
        $donnees = $request->validate([
            'actives' => ['required', 'boolean'],
        ]);

        $request->user()->update([
            'notifications_actives' => (bool) $donnees['actives'],
        ]);

        return back()->with(
            'succes',
            $donnees['actives']
                ? 'Notifications activées : vous serez prévenu des nouveaux communiqués.'
                : 'Notifications désactivées : plus aucun envoi, vous restez libre de les réactiver à tout moment.'
        );
    }
}
