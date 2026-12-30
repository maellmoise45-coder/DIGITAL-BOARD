<?php

namespace App\Support;

use App\Models\Classe;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * Import de la base des etudiants a partir d'un fichier Excel (.xlsx)
 * ou CSV — utilise par l'interface web (UC12) ET par la commande
 * `php artisan etudiants:importer fichier.xlsx` (mises a jour automatiques).
 */
class ImportEtudiants
{
    /** Colonnes exigees par le rapport (annexe 1). */
    public const COLONNES = ['matricule', 'nom', 'prenom', 'email', 'niveau', 'classe', 'filiere'];

    /**
     * Colonne optionnelle « role » du nouveau cahier des charges.
     * Roles autorises a l'import (jamais super_admin) :
     *   etudiant / president  -> lignes etudiantes (classe + niveau obligatoires)
     *   enseignant / admin    -> lignes enseignants (sans classe)
     */
    public const ROLES_IMPORT = [
        'etudiant' => 'Étudiant',
        'president' => 'Président des étudiants',
        'enseignant' => 'Enseignant',
        'administrateur' => 'Administrateur',
    ];

    /* ------------------------------------------------------------------ */
    /* Lecture + controle                                                   */
    /* ------------------------------------------------------------------ */

    /**
     * Lit un fichier .xlsx ou .csv et renvoie :
     *   ['total' => n, 'valides' => [...], 'erreurs' => [['ligne','message','matricule']]]
     */
    public static function analyser(string $chemin): array
    {
        $estXlsx = self::estExcel($chemin);
        $tableau = $estXlsx ? self::lireXlsx($chemin) : self::lireCsv($chemin);

        if ($tableau === []) {
            return ['total' => 0, 'valides' => [], 'erreurs' => [
                ['ligne' => 1, 'message' => 'Fichier vide ou illisible.', 'matricule' => ''],
            ]];
        }

        $nettoyer = fn ($c) => strtolower(trim(str_replace(['"', "\xEF\xBB\xBF"], '', (string) $c)));

        if ($estXlsx) {
            // premiere ligne = en-tetes (tableau de cellules)
            $entete = array_map($nettoyer, array_shift($tableau));
        } else {
            // premiere ligne = en-tetes CSV (separateur detecte)
            $premiere = (string) array_shift($tableau);
            $entete = array_map($nettoyer, str_getcsv($premiere, self::separateur($premiere), '"', '\\'));
        }

        $manquantes = array_diff(self::COLONNES, $entete);
        if (count($manquantes) > 0) {
            return ['total' => 0, 'valides' => [], 'erreurs' => [
                ['ligne' => 1, 'message' => 'Colonnes manquantes : ' . implode(', ', $manquantes) . '.', 'matricule' => ''],
            ]];
        }

        $valides = [];
        $erreurs = [];
        $matriculesVus = [];
        $emailsVus = [];
        $numero = 1;

        foreach ($tableau as $ligne) {
            $numero++;

            if (is_string($ligne)) {
                if (trim($ligne) === '') {
                    continue;
                }
                $valeurs = str_getcsv($ligne, self::separateur($ligne), '"', '\\');
            } else {
                $valeurs = $ligne;
            }

            $rangee = [];
            foreach ($entete as $i => $cle) {
                $rangee[$cle] = trim(str_replace('"', '', (string) ($valeurs[$i] ?? '')));
            }

            // Colonne « role » optionnelle : vide -> etudiant.
            $role = self::normaliserRole($rangee['role'] ?? '');
            if ($role === null) {
                $erreurs[] = ['ligne' => $numero, 'message' => 'Rôle « ' . $rangee['role'] . ' » non autorisé à l\'import. Valeurs possibles : étudiant, président, enseignant, administrateur.', 'matricule' => $rangee['matricule'] ?? ''];
                continue;
            }
            $rangee['role'] = $role;

            $probleme = self::controlerLigne($rangee);
            if ($probleme !== null) {
                $erreurs[] = ['ligne' => $numero, 'message' => $probleme, 'matricule' => $rangee['matricule'] ?? ''];
                continue;
            }

            $matricule = strtoupper($rangee['matricule']);
            $email = strtolower($rangee['email']);

            if (isset($matriculesVus[$matricule])) {
                $erreurs[] = ['ligne' => $numero, 'message' => 'Doublon : ce matricule figure déjà à la ligne ' . $matriculesVus[$matricule] . ' du fichier.', 'matricule' => $rangee['matricule']];
                continue;
            }
            if (isset($emailsVus[$email])) {
                $erreurs[] = ['ligne' => $numero, 'message' => 'Doublon : cet e-mail figure déjà à la ligne ' . $emailsVus[$email] . ' du fichier.', 'matricule' => $rangee['matricule']];
                continue;
            }
            if (User::where('matricule', $rangee['matricule'])->exists()) {
                $erreurs[] = ['ligne' => $numero, 'message' => 'Doublon : ce matricule existe déjà, ligne ignorée.', 'matricule' => $rangee['matricule']];
                continue;
            }
            if (User::where('email', $rangee['email'])->exists()) {
                $erreurs[] = ['ligne' => $numero, 'message' => 'Doublon : cet e-mail existe déjà, ligne ignorée.', 'matricule' => $rangee['matricule']];
                continue;
            }

            $matriculesVus[$matricule] = $numero;
            $emailsVus[$email] = $numero;
            $valides[] = $rangee;
        }

        return ['total' => count($valides) + count($erreurs), 'valides' => $valides, 'erreurs' => $erreurs];
    }

    /* ------------------------------------------------------------------ */
    /* Creation des comptes                                                 */
    /* ------------------------------------------------------------------ */

    /**
     * Cree les comptes inactifs + codes d'activation.
     * @return array{crees: array<int, array{matricule: string, nom: string, email: string, code: string}>, classesManquantes: array<int, string>}
     */
    public static function creerComptes(array $lignes): array
    {
        $crees = [];
        $classesManquantes = [];

        DB::transaction(function () use ($lignes, &$crees, &$classesManquantes) {
            foreach ($lignes as $rangee) {
                $role = $rangee['role'] ?? 'etudiant';
                $estEtudiant = in_array($role, ['etudiant', 'president'], true);

                $classe = null;
                if ($estEtudiant) {
                    $classe = Classe::where('nom', $rangee['classe'])->first();

                    if ($classe === null) {
                        $classesManquantes[] = $rangee['classe'];
                    }
                }

                $code = strtoupper(Str::random(6));

                $utilisateur = User::create([
                    'matricule' => $rangee['matricule'],
                    'nom' => mb_strtoupper($rangee['nom']),
                    'prenom' => ucwords(mb_strtolower($rangee['prenom'])),
                    'email' => $rangee['email'],
                    'date_naissance' => null,
                    'role' => $role,
                    'classe_id' => $classe?->id,
                    'niveau' => $estEtudiant
                        ? (is_numeric($rangee['niveau']) ? (int) $rangee['niveau'] : $classe?->niveau)
                        : null,
                    'actif' => false,
                    'code_activation' => $code,
                    'code_expire_le' => now()->addDays(7),
                    'password' => null,
                ]);

                $crees[] = [
                    'matricule' => $utilisateur->matricule,
                    'nom' => $utilisateur->nomComplet(),
                    'email' => $utilisateur->email,
                    'role' => $role,
                    'code' => $code,
                ];
            }
        });

        return ['crees' => $crees, 'classesManquantes' => array_values(array_unique($classesManquantes))];
    }

    /* ------------------------------------------------------------------ */
    /* Lecture des fichiers                                                 */
    /* ------------------------------------------------------------------ */

    /**
     * Le fichier est-il un classeur .xlsx ?
     * (extension, ou signature « PK » du zip — un fichier envoye par le
     * navigateur n'a pas forcement d'extension).
     */
    private static function estExcel(string $chemin): bool
    {
        if (strtolower(pathinfo($chemin, PATHINFO_EXTENSION)) === 'xlsx') {
            return true;
        }

        $tete = (string) @file_get_contents($chemin, false, null, 0, 2);

        return $tete === 'PK';
    }

    /** @return array<int, array<int, string>|string> */
    private static function lireCsv(string $chemin): array
    {
        $contenu = @file_get_contents($chemin);
        if ($contenu === false || trim($contenu) === '') {
            return [];
        }

        $lignes = preg_split('/\r\n|\r|\n/', trim($contenu));

        return $lignes;
    }

    private static function separateur(string $premiereLigne): string
    {
        $separateur = ',';
        foreach ([',', ';', "\t"] as $s) {
            if (substr_count($premiereLigne, $s) >= substr_count($premiereLigne, $separateur)) {
                $separateur = $s;
            }
        }

        return $separateur;
    }

    /**
     * Lit un classeur .xlsx (OOXML) : compatible Excel, LibreOffice,
     * Google Sheets (export) et les fichiers generes par ce projet.
     *
     * @return array<int, array<int, string>>
     */
    public static function lireXlsx(string $chemin): array
    {
        if (! class_exists(ZipArchive::class)) {
            return [];
        }

        $zip = new ZipArchive();
        if ($zip->open($chemin) !== true) {
            return [];
        }

        // chaines partagees (Excel ecrit souvent les textes la-dedans)
        $partagees = [];
        $brut = $zip->getFromName('xl/sharedStrings.xml');
        if (is_string($brut)) {
            $doc = new \DOMDocument();
            if (@$doc->loadXML($brut)) {
                foreach ($doc->getElementsByTagName('si') as $si) {
                    $texte = '';
                    foreach ($si->getElementsByTagName('t') as $t) {
                        $texte .= $t->textContent;
                    }
                    $partagees[] = $texte;
                }
            }
        }

        $feuille = null;
        for ($i = 0; $i < $zip->numFiles && $feuille === null; $i++) {
            $nom = $zip->getNameIndex($i);
            if (preg_match('#^xl/worksheets/sheet1?\.xml$#', (string) $nom)) {
                $feuille = $zip->getFromIndex($i);
            }
        }
        $zip->close();

        if (! is_string($feuille) || trim($feuille) === '') {
            return [];
        }

        $doc = new \DOMDocument();
        if (! @$doc->loadXML($feuille)) {
            return [];
        }

        $lignes = [];
        foreach ($doc->getElementsByTagName('row') as $row) {
            $cellules = [];
            foreach ($row->getElementsByTagName('c') as $c) {
                $ref = $c->getAttribute('r');                 // ex. : C7
                $colonne = $ref !== '' ? self::numeroColonne($ref) : count($cellules);
                $type = $c->getAttribute('t');
                $valeur = '';

                if ($type === 'inlineStr') {
                    foreach ($c->getElementsByTagName('t') as $t) {
                        $valeur .= $t->textContent;
                    }
                } else {
                    $v = $c->getElementsByTagName('v')->item(0);
                    if ($v !== null) {
                        $valeur = $v->textContent;
                        if ($type === 's') {
                            $valeur = $partagees[(int) $valeur] ?? '';
                        }
                    }
                }

                $cellules[$colonne] = trim($valeur);
            }

            if ($cellules === []) {
                continue;
            }

            ksort($cellules);
            $ligne = [];
            $max = max(array_keys($cellules));
            for ($i = 0; $i <= $max; $i++) {
                $ligne[] = $cellules[$i] ?? '';
            }
            $lignes[] = $ligne;
        }

        return $lignes;
    }

    /** "C7" -> 2 (colonne C = index 2, zero-based). */
    private static function numeroColonne(string $reference): int
    {
        preg_match('/^([A-Z]+)/', $reference, $m);
        $lettres = $m[1] ?? 'A';
        $n = 0;
        for ($i = 0; $i < strlen($lettres); $i++) {
            $n = $n * 26 + (ord($lettres[$i]) - 64);
        }

        return $n - 1;
    }

    /* ------------------------------------------------------------------ */
    /* Controle d'une ligne                                                 */
    /* ------------------------------------------------------------------ */

    public static function controlerLigne(array $rangee): ?string
    {
        $role = $rangee['role'] ?? 'etudiant';
        $estEtudiant = in_array($role, ['etudiant', 'president'], true);

        // Ligne etudiante : toutes les colonnes du rapport sont obligatoires.
        // Ligne enseignant : matricule, nom, prenom, e-mail suffisent.
        $exigees = $estEtudiant ? self::COLONNES : ['matricule', 'nom', 'prenom', 'email'];
        foreach ($exigees as $colonne) {
            if (! isset($rangee[$colonne]) || $rangee[$colonne] === '') {
                return 'Valeur manquante dans la colonne « ' . $colonne . ' ».';
            }
        }

        // matricules de l'IAI : lettres, chiffres, points, tirets (ex. GL.CMR.Y004.2526G)
        if (! preg_match('/^[A-Za-z0-9_.-]{3,60}$/', $rangee['matricule'])) {
            return 'Matricule invalide.';
        }

        if (! filter_var($rangee['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Adresse e-mail invalide.';
        }

        if ($estEtudiant && (! is_numeric($rangee['niveau'] ?? null)
            || ! in_array((int) $rangee['niveau'], [1, 2, 3], true))) {
            return 'Niveau invalide (attendu : 1, 2 ou 3).';
        }

        return null;
    }

    /* ------------------------------------------------------------------ */
    /* Colonne « role »                                                     */
    /* ------------------------------------------------------------------ */

    /**
     * Ramene la valeur de la colonne « role » vers une cle du systeme.
     *   - chaîne vide -> 'etudiant' (valeur par defaut) ;
     *   - valeur inconnue ou interdite (super_admin, representant...) -> null.
     */
    public static function normaliserRole(string $brut): ?string
    {
        $valeur = self::sansAccents(mb_strtolower(trim($brut)));

        if ($valeur === '') {
            return 'etudiant';
        }

        $alias = [
            'etudiant' => 'etudiant',
            'etudiants' => 'etudiant',
            'president' => 'president',
            'president des etudiants' => 'president',
            'enseignant' => 'enseignant',
            'enseignants' => 'enseignant',
            'administrateur' => 'administrateur',
            'admin' => 'administrateur',
        ];

        return $alias[$valeur] ?? null;
    }

    /** Supprime les accents pour comparer sans se soucier des majuscules. */
    private static function sansAccents(string $texte): string
    {
        return strtr($texte, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i',
            'ô' => 'o', 'ö' => 'o', 'ó' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ç' => 'c', 'œ' => 'oe', 'æ' => 'ae',
        ]);
    }
}
