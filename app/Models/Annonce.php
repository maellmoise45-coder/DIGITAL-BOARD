<?php

namespace App\Models;

use App\Support\Categorie;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Une annonce du babillard.
 *
 * Cycle de vie (diagramme etat-transition du rapport) :
 *   brouillon -> soumise -> publiee
 *                    \-> rejettee -> soumise (nouvelle tentative)
 *   brouillon -> publiee (publication directe, UC10)
 */
class Annonce extends Model
{
    public const STATUTS = [
        'brouillon' => 'Brouillon',
        'soumise' => 'Soumise à validation',
        'publiee' => 'Publiée',
        'rejettee' => 'Rejetée',
    ];

    protected $fillable = [
        'titre',
        'contenu',
        'categorie',
        'statut',
        'auteur_id',
        'valideur_id',
        'motif_rejet',
        'soumise_le',
        'publiee_le',
        'traitee_le',
        'archivee_le',
    ];

    protected function casts(): array
    {
        return [
            'soumise_le' => 'datetime',
            'publiee_le' => 'datetime',
            'traitee_le' => 'datetime',
            'archivee_le' => 'datetime',
        ];
    }

    /** Annonce rangee dans les archives ? */
    public function estArchivee(): bool
    {
        return $this->archivee_le !== null;
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    public function valideur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valideur_id');
    }

    public function ciblages(): HasMany
    {
        return $this->hasMany(Ciblage::class);
    }

    public function pieces(): HasMany
    {
        return $this->hasMany(PieceJointe::class);
    }

    public function libelleStatut(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function libelleCategorie(): string
    {
        return Categorie::libelle($this->categorie);
    }

    /** Annexe 2 : cette categorie exige-t-elle une validation ? */
    public function validationRequise(): bool
    {
        return Categorie::validationRequise($this->categorie);
    }

    /** Annexe 2 : cette categorie peut-elle etre publiee directement ? */
    public function publicationDirectePossible(): bool
    {
        return Categorie::publicationDirectePossible($this->categorie);
    }

    /**
     * Annonces visibles par un utilisateur (ou par un visiteur sans compte).
     *
     * Regles de ciblage (UC14) : ecole = tout le monde,
     * personnel = tout le personnel, niveau/filiere/classe = selon l'utilisateur.
     */
    public function scopeVisiblesPour(Builder $q, ?User $u): Builder
    {
        return $q->where(function (Builder $w) use ($u) {
            // Cible "toute l'ecole" : visible par tous.
            $w->whereIn('annonces.id', function ($sub) {
                $sub->select('annonce_id')->from('ciblages')->where('type', 'ecole');
            });

            if ($u === null) {
                return;
            }

            // Le personnel voit les annonces ciblees "personnel".
            if ($u->estPersonnel()) {
                $w->orWhereIn('annonces.id', function ($sub) {
                    $sub->select('annonce_id')->from('ciblages')->where('type', 'personnel');
                });
            }

            $niveau = $u->niveauEffetif();
            if ($niveau !== null) {
                $w->orWhereIn('annonces.id', function ($sub) use ($niveau) {
                    $sub->select('annonce_id')->from('ciblages')
                        ->where('type', 'niveau')->where('valeur', (string) $niveau);
                });
            }

            if ($u->classe_id && $u->classe) {
                $filiere = $u->classe->filiere;
                $nomClasse = $u->classe->nom;

                $w->orWhereIn('annonces.id', function ($sub) use ($filiere) {
                    $sub->select('annonce_id')->from('ciblages')
                        ->where('type', 'filiere')->where('valeur', $filiere);
                });

                $w->orWhereIn('annonces.id', function ($sub) use ($nomClasse) {
                    $sub->select('annonce_id')->from('ciblages')
                        ->where('type', 'classe')->where('valeur', $nomClasse);
                });
            }
        });
    }

    public function scopeNonArchivees(Builder $q): Builder
    {
        return $q->whereNull('archivee_le');
    }

    public function scopeArchivees(Builder $q): Builder
    {
        return $q->whereNotNull('archivee_le');
    }

    /** Destinataires lisibles : "Toute l'école", "Niveau 2"... */
    public function cibleLisible(): string
    {
        $parts = $this->ciblages->map(function (Ciblage $c) {
            return match ($c->type) {
                'ecole' => 'Toute l\'école',
                'personnel' => 'Personnel',
                'niveau' => 'Niveau ' . $c->valeur,
                'filiere' => $c->valeur,
                'classe' => $c->valeur,
                default => $c->valeur,
            };
        });

        return $parts->isEmpty() ? 'Aucune cible' : $parts->implode(', ');
    }
}
