<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Donnees fictives de test (annexe 3 du rapport).
 * Aucune information reelle sur l'ecole n'est utilisee ici.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ClasseSeeder::class,
            UtilisateurSeeder::class,
            AnnonceSeeder::class,
        ]);
    }
}
