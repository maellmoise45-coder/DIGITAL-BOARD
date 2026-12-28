<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\Request;

/**
 * Abonnement aux notifications push (fonction type "messagerie") :
 * l'utilisateur autorise les notifications, son navigateur fournit un
 * abonnement que l'on enregistre, puis le serveur pousse les annonces.
 */
class AbonnementController
{
    /** Etat de l'abonnement + cle publique VAPID (appelé par la page). */
    public function etat(Request $request)
    {
        return response()->json([
            'cle_publique' => config('push.vapid.public_key'),
            'abonne' => PushSubscription::where('user_id', $request->user()->id)->exists(),
        ]);
    }

    /** Enregistrer l'abonnement donné par le navigateur. */
    public function enregistrer(Request $request)
    {
        $donnees = $request->validate([
            'endpoint' => ['required', 'string', 'max:2000'],
            'p256dh'   => ['required', 'string', 'max:128'],
            'auth'     => ['required', 'string', 'max:64'],
        ]);

        PushSubscription::updateOrCreate(
            ['endpoint' => $donnees['endpoint']],
            [
                'user_id' => $request->user()->id,
                'p256dh'  => $donnees['p256dh'],
                'auth'    => $donnees['auth'],
            ]
        );

        return response()->json(['ok' => true, 'abonne' => true]);
    }

    /** Se désabonner (le bouton devient "Désactiver"). */
    public function supprimer(Request $request)
    {
        $donnees = $request->validate([
            'endpoint' => ['required', 'string', 'max:2000'],
        ]);

        PushSubscription::where('user_id', $request->user()->id)
            ->where('endpoint', $donnees['endpoint'])
            ->delete();

        return response()->json(['ok' => true, 'abonne' => false]);
    }
}
