<?php

namespace App\Support;

/**
 * Categories d'annonces et regles de validation (annexe 2 du rapport).
 *
 * validation    = « Validation obligatoire » avant publication
 * directe       = « Peut publier directement » sans validation
 */
final class Categorie
{
    public const LISTE = [
        'communique' => [
            'libelle' => 'Communiqué officiel',
            'validation' => true,
            'directe' => false,
        ],
        'discipline' => [
            'libelle' => 'Discipline',
            'validation' => true,
            'directe' => false,
        ],
        'frais' => [
            'libelle' => 'Frais',
            'validation' => true,
            'directe' => false,
        ],
        'examens' => [
            'libelle' => 'Calendrier des examens',
            'validation' => true,
            'directe' => false,
        ],
        'changement_salle' => [
            'libelle' => 'Changement de salle',
            'validation' => false,
            'directe' => true,
        ],
        'absence' => [
            'libelle' => 'Absence d\'enseignant',
            'validation' => false,
            'directe' => true,
        ],
        'rappel' => [
            'libelle' => 'Rappel',
            'validation' => false,
            'directe' => true,
        ],
        'autre' => [
            'libelle' => 'Autre',
            'validation' => true,
            'directe' => false,
        ],
    ];

    /**
     * Etape 10 : seules les 4 premieres categories + « Autre » sont
     * proposees au redacteur (les autres restent affichees pour les
     * annonces deja enregistrees).
     */
    public const AFFICHEES = ['communique', 'discipline', 'frais', 'examens', 'autre'];

    public static function toutes(): array
    {
        return self::LISTE;
    }

    /** Les categories visibles dans le formulaire de redaction. */
    public static function auChoix(): array
    {
        return array_intersect_key(self::LISTE, array_flip(self::AFFICHEES));
    }

    public static function libelle(string $cle): string
    {
        return self::LISTE[$cle]['libelle'] ?? $cle;
    }

    public static function validationRequise(string $cle): bool
    {
        return (bool) (self::LISTE[$cle]['validation'] ?? false);
    }

    public static function publicationDirectePossible(string $cle): bool
    {
        return (bool) (self::LISTE[$cle]['directe'] ?? false);
    }

    /** Les cles dans l'ordre du rapport. */
    public static function cles(): array
    {
        return array_keys(self::LISTE);
    }
}
