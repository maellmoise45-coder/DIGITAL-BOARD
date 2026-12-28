<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Compte utilisateur du babillard.
 *
 * Un compte est cree inactif par l'administrateur (import CSV) puis active
 * avec : matricule + date de naissance + code recu par e-mail (UC01).
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'email',
        'date_naissance',
        'role',
        'classe_id',
        'niveau',
        'actif',
        'code_activation',
        'code_expire_le',
        'delegation_active',
        'delegue_de',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'code_activation',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'code_expire_le' => 'datetime',
            'actif' => 'boolean',
            'delegation_active' => 'boolean',
            'password' => 'string',
        ];
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function annonces(): HasMany
    {
        return $this->hasMany(Annonce::class, 'auteur_id');
    }

    public function deleguePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delegue_de');
    }

    /** Liste des roles du systeme (8 acteurs du rapport). */
    public const ROLES = [
        'admin' => 'Administrateur',
        'representant' => 'Représentant résident',
        'delegue' => 'Délégué du représentant',
        'daa' => 'DAA',
        'resp_niveau' => 'Responsable de niveau',
        'enseignant' => 'Enseignant',
        'president' => 'Président des étudiants',
        'etudiant' => 'Étudiant',
    ];

    /** Roles autorisés a rediger une annonce (UC07). */
    public const AUTEURS = ['enseignant', 'daa', 'resp_niveau', 'president', 'representant', 'admin'];

    public function libelleRole(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function estPersonnel(): bool
    {
        return $this->role !== 'etudiant';
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** UC07 : peut-il rediger une annonce ? */
    public function peutRediger(): bool
    {
        return in_array($this->role, self::AUTEURS, true);
    }

    /** UC09 : representant, ou personne deleguee par lui. */
    public function peutValider(): bool
    {
        if ($this->role === 'representant') {
            return true;
        }

        return $this->delegation_active && $this->delegue_de !== null && $this->estPersonnel();
    }

    /** UC10 : peut publier directement (DAA, responsable de niveau). */
    public function peutPublierDirectement(): bool
    {
        return in_array($this->role, ['daa', 'resp_niveau', 'representant', 'admin'], true);
    }

    /** Niveau de l'utilisateur : celui de sa classe ou celui de sa responsabilite. */
    public function niveauEffetif(): ?int
    {
        if ($this->classe_id && $this->classe) {
            return (int) $this->classe->niveau;
        }

        return $this->niveau !== null ? (int) $this->niveau : null;
    }

    public function nomComplet(): string
    {
        return trim($this->nom . ' ' . $this->prenom);
    }
}
