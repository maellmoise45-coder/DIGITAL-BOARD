<?php

namespace Database\Seeders;

use App\Models\Classe;
use Illuminate\Database\Seeder;

/**
 * Les 31 classes de l'ecole (rapport, partie I, § Organisation des etudes).
 */
class ClasseSeeder extends Seeder
{
    public function run(): void
    {
        $lignes = [
            // [nom, niveau, filiere, section]
            ['L1A', 1, 'Informatique', 'francophone'],
            ['L1B', 1, 'Informatique', 'francophone'],
            ['L1C', 1, 'Informatique', 'francophone'],
            ['L1D', 1, 'Informatique', 'francophone'],
            ['L1E', 1, 'Informatique', 'francophone'],
            ['L1F', 1, 'Informatique', 'francophone'],
            ['L1G', 1, 'Informatique', 'francophone'],
            ['L1H', 1, 'Informatique', 'francophone'],
            ['BA1A', 1, 'Software Engineering', 'anglophone'],
            ['BA1B', 1, 'Software Engineering', 'anglophone'],
            ['BA1C', 1, 'Software Engineering', 'anglophone'],

            ['L2A', 2, 'Informatique', 'francophone'],
            ['L2B', 2, 'Informatique', 'francophone'],
            ['L2C', 2, 'Informatique', 'francophone'],
            ['L2D', 2, 'Informatique', 'francophone'],
            ['L2E', 2, 'Informatique', 'francophone'],
            ['L2F', 2, 'Informatique', 'francophone'],
            ['L2G', 2, 'Informatique', 'francophone'],
            ['L2H', 2, 'Informatique', 'francophone'],
            ['BA2A', 2, 'Software Engineering', 'anglophone'],
            ['BA2B', 2, 'Software Engineering', 'anglophone'],
            ['BA2C', 2, 'Software Engineering', 'anglophone'],

            ['SE3A', 3, 'Systèmes et réseaux', 'francophone'],
            ['SE3B', 3, 'Systèmes et réseaux', 'francophone'],
            ['SE3C', 3, 'Systèmes et réseaux', 'francophone'],
            ['GL3A', 3, 'Génie logiciel', 'francophone'],
            ['GL3B', 3, 'Génie logiciel', 'francophone'],
            ['GL3C', 3, 'Génie logiciel', 'francophone'],
            ['BA3A', 3, 'Software Engineering', 'anglophone'],
            ['BA3B', 3, 'Software Engineering', 'anglophone'],
            ['BA3C', 3, 'Software Engineering', 'anglophone'],
        ];

        foreach ($lignes as [$nom, $niveau, $filiere, $section]) {
            Classe::updateOrCreate(
                ['nom' => $nom],
                ['niveau' => $niveau, 'filiere' => $filiere, 'section' => $section]
            );
        }
    }
}
