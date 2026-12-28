<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Piece jointe d'une annonce (UC15). */
class PieceJointe extends Model
{
    protected $fillable = ['annonce_id', 'nom_original', 'chemin', 'taille', 'mime'];

    protected function casts(): array
    {
        return [
            'taille' => 'integer',
        ];
    }

    public function annonce(): BelongsTo
    {
        return $this->belongsTo(Annonce::class);
    }

    /** Taille lisible : "1,2 Mo". */
    public function tailleLisible(): string
    {
        $o = $this->taille;
        if ($o < 1024) {
            return $o . ' o';
        }
        if ($o < 1048576) {
            return round($o / 1024, 1) . ' Ko';
        }

        return round($o / 1048576, 1) . ' Mo';
    }
}
