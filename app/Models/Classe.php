<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Une classe de l'ecole (31 au total, voir rapport partie I). */
class Classe extends Model
{
    protected $fillable = ['nom', 'niveau', 'filiere', 'section'];

    protected function casts(): array
    {
        return [
            'niveau' => 'integer',
        ];
    }

    public function etudiants(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function libelleComplet(): string
    {
        return $this->nom . ' (niveau ' . $this->niveau . ' - ' . $this->filiere . ')';
    }
}
