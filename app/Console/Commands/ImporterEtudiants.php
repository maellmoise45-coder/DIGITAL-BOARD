<?php

namespace App\Console\Commands;

use App\Support\ImportEtudiants;
use Illuminate\Console\Command;

/**
 * Mise a jour de la base des etudiants a partir d'un fichier Excel ou CSV.
 *
 *   php artisan etudiants:importer "C:\listes\L2G_niveau2.xlsx"          -> analyse seule
 *   php artisan etudiants:importer "C:\listes\L2G_niveau2.xlsx" --creer  -> cree les comptes
 *
 * Sur AlwaysData : planifier la commande (tache cron du panneau) pour une
 * mise a jour automatique chaque fois que le fichier est remplace.
 */
class ImporterEtudiants extends Command
{
    protected $signature = 'etudiants:importer
        {fichier : Chemin du fichier .xlsx ou .csv a importer}
        {--creer : Creer reellement les comptes (sinon : analyse seule)}
        {--silencieux : N affiche que les erreurs}';

    protected $description = 'Analyse puis importe une liste d etudiants (Excel .xlsx ou CSV) dans la base';

    public function handle(): int
    {
        $chemin = $this->argument('fichier');

        if (! is_readable($chemin)) {
            $this->error('Fichier introuvable : ' . $chemin);

            return self::FAILURE;
        }

        $analyse = ImportEtudiants::analyser($chemin);
        $silencieux = (bool) $this->option('silencieux');

        if (! $silencieux) {
            $this->info('Fichier        : ' . $chemin);
            $this->info('Lignes lues    : ' . $analyse['total']);
            $this->info('Lignes valides : ' . count($analyse['valides']));
            $this->info('Lignes en erreur : ' . count($analyse['erreurs']));
        }

        if (count($analyse['erreurs']) > 0) {
            $this->newLine();
            $this->warn('Lignes ignorees :');
            foreach ($analyse['erreurs'] as $erreur) {
                $this->line('  ligne ' . str_pad($erreur['ligne'], 3) . ' | ' . $erreur['matricule'] . ' | ' . $erreur['message']);
            }
        }

        if (count($analyse['valides']) === 0) {
            $this->newLine();
            $this->error('Aucune ligne valide : rien a importer.');

            return self::FAILURE;
        }

        if (! $this->option('creer')) {
            $this->newLine();
            $this->comment('Analyse terminee. Ajoutez --creer pour creer les ' . count($analyse['valides']) . ' compte(s).');

            return self::SUCCESS;
        }

        $resultat = ImportEtudiants::creerComptes($analyse['valides']);

        $this->newLine();
        $this->info(count($resultat['crees']) . ' compte(s) cree(s) (inactifs, avec code d activation).');

        if ($resultat['classesManquantes'] !== []) {
            $this->warn('Classes inconnues (comptes crees sans classe) : ' . implode(', ', $resultat['classesManquantes']));
        }

        if (! $silencieux) {
            $this->newLine();
            $this->table(['Matricule', 'Nom', 'E-mail', 'Code'], array_map(
                fn ($c) => [$c['matricule'], $c['nom'], $c['email'], $c['code']],
                $resultat['crees']
            ));
        }

        return self::SUCCESS;
    }
}
