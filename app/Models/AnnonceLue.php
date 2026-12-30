<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Etape 11 : trace d'un communique deja ouvert par un utilisateur.
 * Sert au badge vert du nombre de communiques non lus.
 */
class AnnonceLue extends Model
{
    protected $table = 'annonces_lues';

    protected $fillable = ['user_id', 'annonce_id', 'lu_le'];

    protected $casts = ['lu_le' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function annonce(): BelongsTo
    {
        return $this->belongsTo(Annonce::class);
    }
}
