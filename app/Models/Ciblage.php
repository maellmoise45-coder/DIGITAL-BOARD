<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Destinataire d'une annonce : ecole | personnel | niveau | filiere | classe. */
class Ciblage extends Model
{
    protected $fillable = ['annonce_id', 'type', 'valeur'];

    public const TYPES = [
        'ecole' => 'Toute l\'école',
        'personnel' => 'Personnel',
        'niveau' => 'Niveau',
        'filiere' => 'Filière',
        'classe' => 'Classe',
    ];

    public function annonce(): BelongsTo
    {
        return $this->belongsTo(Annonce::class);
    }
}
