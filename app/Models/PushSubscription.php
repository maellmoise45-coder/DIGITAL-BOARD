<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Abonnement Web Push d'un navigateur.
 *
 * Quand l'utilisateur clique sur "Activer les notifications", son
 * navigateur fournit un abonnement (endpoint + 2 cles) que l'on enregistre
 * ici ; le serveur s'en sert pour pousser les nouvelles annonces.
 */
class PushSubscription extends Model
{
    protected $fillable = ['user_id', 'endpoint', 'p256dh', 'auth'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
