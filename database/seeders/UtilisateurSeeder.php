<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Comptes de test (donnees fictives).
 *
 * Mot de passe commun : password123
 * Un compte est laisse INACTIF pour tester l'UC01 :
 *   matricule IAI25001 / date de naissance 14/03/2005 / code ABC123
 */
class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        $mdp = Hash::make('password123');

        $staff = [
            ['ADMIN01', 'MBALA', 'Super administrateur', 'admin@iaicameroun.com', 'super_admin', null, null, '1985-04-12'],
            ['REP01', 'NTSOBO', 'Administrateur', 'representant@iaicameroun.com', 'administrateur', null, null, '1980-09-03'],
            ['DAA01', 'OWONA', 'Administrateur', 'daa@iaicameroun.com', 'administrateur', null, null, '1983-01-22'],
            ['RESP02', 'KAMGA', 'Administrateur niveau 2', 'resp.n2@iaicameroun.com', 'administrateur', null, 2, '1982-07-15'],
            ['ENS01', 'FOUDA', 'Enseignant', 'enseignant@iaicameroun.com', 'enseignant', null, null, '1979-11-30'],
            ['PRES01', 'NGUELE', 'Président étudiants', 'president@iaicameroun.com', 'president', null, null, '2002-06-18'],
            ['DEL01', 'MBALA', 'Délégué', 'delegue@iaicameroun.com', 'administrateur', null, null, '1991-08-24'],
        ];

        foreach ($staff as [$matricule, $nom, $prenom, $email, $role, $classe, $niveau, $naissance]) {
            User::updateOrCreate(
                ['matricule' => $matricule],
                [
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'role' => $role,
                    'classe_id' => $classe,
                    'niveau' => $niveau,
                    'date_naissance' => $naissance,
                    'actif' => true,
                    'password' => $mdp,
                ]
            );
        }

        // Etudiants actifs (tous fictifs).
        $etudiants = [
            ['IAI25002', 'KAMGA', 'Paul', 'paul.kamga@iaicameroun.com', 'BA1A', '2005-05-21'],
            ['IAI25003', 'TCHOUA', 'Jean', 'jean.tchoua@iaicameroun.com', 'L2C', '2004-02-11'],
            ['IAI25004', 'MVONDO', 'Sarah', 'sarah.mvondo@iaicameroun.com', 'L1B', '2005-08-09'],
            ['IAI25005', 'OBAMA', 'Carl', 'carl.obama@iaicameroun.com', 'L1C', '2005-12-02'],
            ['IAI25013', 'EYENGA', 'Lea', 'lea.eyenga@iaicameroun.com', 'L2A', '2004-03-27'],
            ['IAI25031', 'TCHINDA', 'Roland', 'roland.tchinda@iaicameroun.com', 'SE3A', '2003-10-14'],
            ['IAI25034', 'BASSONG', 'Karine', 'karine.bassong@iaicameroun.com', 'GL3A', '2003-07-05'],
            ['IAI25037', 'EYENGA', 'Loic', 'loic.eyenga@iaicameroun.com', 'BA3A', '2003-01-19'],
        ];

        foreach ($etudiants as [$matricule, $nom, $prenom, $email, $classeNom, $naissance]) {
            User::updateOrCreate(
                ['matricule' => $matricule],
                [
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'role' => 'etudiant',
                    'classe_id' => Classe::where('nom', $classeNom)->value('id'),
                    'date_naissance' => $naissance,
                    'actif' => true,
                    'password' => $mdp,
                ]
            );
        }

        // Compte INACTIF pour tester l'activation (UC01).
        User::updateOrCreate(
            ['matricule' => 'IAI25001'],
            [
                'nom' => 'NGUEMA',
                'prenom' => 'Marie',
                'email' => 'marie.nguema@iaicameroun.com',
                'role' => 'etudiant',
                'classe_id' => Classe::where('nom', 'L1A')->value('id'),
                'date_naissance' => '2005-03-14',
                'actif' => false,
                'code_activation' => 'ABC123',
                'code_expire_le' => now()->addDays(7),
                'password' => null,
            ]
        );
    }
}
