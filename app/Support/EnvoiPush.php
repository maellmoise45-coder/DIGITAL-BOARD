<?php

namespace App\Support;

use App\Models\PushSubscription;
use App\Models\User;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Envoi des notifications push (Web Push) à tous les abonnés.
 *
 * Une notification est envoyée quand une annonce est publiée : elle arrive
 * sur l'écran de l'utilisateur même si l'application est fermée ( tant que
 * le navigateur est installé sur l'appareil ).
 */
class EnvoiPush
{
    /**
     * @param  string      $titre   titre de la notification
     * @param  string      $message texte court affiché sous le titre
     * @param  string|null $url     page à ouvrir au clic (facultatif)
     * @return int                  nombre de notifications envoyées
     */
    public static function envoyer(string $titre, string $message, ?string $url = null): int
    {
        return self::envoyerVers(PushSubscription::query(), $titre, $message, $url);
    }

    /**
     * Notification personnelle : uniquement a un utilisateur donne
     * (etape 5 — notification du statut a l'auteur du communique).
     */
    public static function envoyerA(User $utilisateur, string $titre, string $message, ?string $url = null): int
    {
        return self::envoyerVers(
            PushSubscription::where('user_id', $utilisateur->id),
            $titre,
            $message,
            $url
        );
    }

    /** @param  \Illuminate\Database\Eloquent\Builder $query abonnements cibles */
    private static function envoyerVers($query, string $titre, string $message, ?string $url = null): int
    {
        /* Etape 11 : les notifications sont desactivables a volonte —
           on ignore les abonnes qui les ont coupees. */
        $query = $query->whereHas('user', function ($q) {
            $q->where('notifications_actives', true);
        });

        $public = config('push.vapid.public_key');
        $prive  = config('push.vapid.private_key');

        if (! $public || ! $prive) {
            return 0;   // cles non configurees : rien a envoyer
        }

        try {
            $webpush = new WebPush([
                'VAPID' => [
                    'subject'    => config('push.vapid.subject'),
                    'publicKey'  => $public,
                    'privateKey' => $prive,
                ],
            ]);
        } catch (\Throwable $e) {
            // Extension curl absente ou cle invalide : la publication
            // ne doit jamais echouer a cause d'une notification.
            logger()->warning('Notification push indisponible : ' . $e->getMessage());

            return 0;
        }

        $payload = json_encode([
            'titre'   => $titre,
            'message' => $message,
            'url'     => $url,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $envoyees = 0;

        foreach ($query->get() as $abonnement) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $abonnement->endpoint,
                    'keys'     => [
                        'p256dh' => $abonnement->p256dh,
                        'auth'   => $abonnement->auth,
                    ],
                ]);

                $rapport = $webpush->sendOneNotification($subscription, $payload);

                if ($rapport->isSuccess()) {
                    $envoyees++;
                } elseif ($rapport->isSubscriptionExpired()) {
                    $abonnement->delete();   // navigateur change : on nettoie
                }
            } catch (\Throwable $e) {
                logger()->warning('Notification push impossible : ' . $e->getMessage());
            }
        }

        return $envoyees;
    }
}
