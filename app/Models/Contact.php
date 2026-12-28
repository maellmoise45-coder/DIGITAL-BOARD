<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UC06 : un etudiant contacte le president des etudiants. */
class Contact extends Model
{
    protected $fillable = ['expediteur_id', 'sujet', 'message', 'lu', 'traite_le'];

    protected function casts(): array
    {
        return [
            'lu' => 'boolean',
            'traite_le' => 'datetime',
        ];
    }

    public function expediteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'expediteur_id');
    }
}
