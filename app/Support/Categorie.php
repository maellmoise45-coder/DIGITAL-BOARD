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
    ];

    public static function toutes(): array
    {
        return self::LISTE;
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
