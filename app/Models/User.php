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
 * avec : matricule + adresse e-mail + code recu par e-mail (UC01).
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
        'notifications_actives',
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
            'notifications_actives' => 'boolean',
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



    /**
     * Liste des roles du systeme : 5 roles.
     * L'ancien representant, ses delegues, le DAA et les responsables
     * de niveau sont reunis dans le role « administrateur ».
     */
    public const ROLES = [
        'super_admin' => 'Super administrateur',
        'president' => 'Président des étudiants',
        'administrateur' => 'Administrateur',
        'enseignant' => 'Enseignant',
        'etudiant' => 'Étudiant',
    ];

    /** Roles autorisés a rediger une annonce (UC07) — pas les etudiants. */
    public const AUTEURS = ['administrateur', 'enseignant', 'president', 'super_admin'];

    public function libelleRole(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function estPersonnel(): bool
    {
        return $this->role !== 'etudiant';
    }

    /** L'etudiant : consultation, telechargement, notifications — aucune interaction. */
    public function estEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    public function estAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /** UC07 : peut-il rediger une annonce ? */
    public function peutRediger(): bool
    {
        return in_array($this->role, self::AUTEURS, true);
    }

    /** UC09 : seuls les administrateurs et le super administrateur valident. */
    public function peutValider(): bool
    {
        return in_array($this->role, ['administrateur', 'super_admin'], true);
    }

    /** UC10 : publication directe (administrateur, super administrateur). */
    public function peutPublierDirectement(): bool
    {
        return in_array($this->role, ['administrateur', 'super_admin'], true);
    }

    /** L'administrateur gere les comptes et l'import. */
    public function gererComptes(): bool
    {
        return $this->role === 'super_admin';
    }

    /** Etape 5 : le president soumet toujours ses communiqes a validation. */
    public function estPresident(): bool
    {
        return $this->role === 'president';
    }

    /** Etape 7 : l'enseignant ne cible que des classes. */
    public function estEnseignant(): bool
    {
        return $this->role === 'enseignant';
    }

    /**
     * Etape 11 : nombre de communiques publies non encore ouverts
     * par cet utilisateur (affiche dans le badge vert du bandeau).
     */
    public function communiquesNonLues(): int
    {
        return Annonce::query()
            ->where('statut', 'publiee')
            ->nonArchivees()
            ->visiblesPour($this)
            ->whereNotIn('id', AnnonceLue::where('user_id', $this->id)->select('annonce_id'))
            ->count();
    }

    /** Etape 11 : l'utilisateur a ouvert ce communique. */
    public function marquerLue(Annonce $annonce): void
    {
        AnnonceLue::firstOrCreate(
            ['user_id' => $this->id, 'annonce_id' => $annonce->id],
            ['lu_le' => now()]
        );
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
