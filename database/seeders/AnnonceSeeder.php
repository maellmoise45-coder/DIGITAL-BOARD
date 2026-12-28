<?php

namespace Database\Seeders;

use App\Models\Annonce;
use App\Models\Ciblage;
use App\Models\PieceJointe;
use App\Models\User;
use App\Support\PdfSimple;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Annonces d'exemple (donnees fictives) : chacune illustre une regle du
 * rapport — validation obligatoire, publication directe, ciblage, pieces
 * jointes, rejet, brouillon.
 */
class AnnonceSeeder extends Seeder
{
    public function run(): void
    {
        $annonces = [
            [
                'titre' => 'Frais de scolarité — session 2026',
                'categorie' => 'frais',
                'statut' => 'publiee',
                'auteur' => 'DAA01',
                'valideur' => 'REP01',
                'contenu' => "Le montant des frais de scolarité pour la session 2026 est le suivant :\n"
                    . "- Niveau 1 : 150 000 FCFA\n- Niveau 2 : 175 000 FCFA\n- Niveau 3 : 200 000 FCFA\n\n"
                    . "Le règlement s'effectue au service comptable avant le 30 du mois. "
                    . "Toute absence de règlement entraîne l'inscription en liste d'attente.",
                'cibles' => [['ecole', 'toutes']],
                'piece' => 'frais_scolarite_2026.pdf',
                'pdf' => ['Frais de scolarite 2026', [
                    'Montants par niveau : 150 000 / 175 000 / 200 000 FCFA.',
                    'Règlement au service comptable avant le 30 du mois.',
                    'Document fictif de démonstration.',
                ]],
                'jours' => 6,
            ],
            [
                'titre' => 'Calendrier des examens du semestre',
                'categorie' => 'examens',
                'statut' => 'publiee',
                'auteur' => 'DAA01',
                'valideur' => 'REP01',
                'contenu' => "Les examens se déroulent du 12 au 30 janvier.\n"
                    . "Le planning détaillé par classe est joint en pièce jointe. "
                    . "Les étudiants doivent se présenter 30 minutes avant l'heure de commencement.",
                'cibles' => [['ecole', 'toutes']],
                'piece' => 'calendrier_examens.pdf',
                'pdf' => ['Calendrier des examens', [
                    'Debut : 12 janvier - Fin : 30 janvier.',
                    'Presentation 30 minutes avant chaque epreuve.',
                    'Document fictif de demonstration.',
                ]],
                'jours' => 5,
            ],
            [
                'titre' => 'Changement de salle : L2A passe de la salle 4 à la salle 7',
                'categorie' => 'changement_salle',
                'statut' => 'publiee',
                'auteur' => 'RESP02',
                'valideur' => null,
                'contenu' => "Le cours de 14h du lundi se tiendra en salle 7 au lieu de la salle 4. "
                    . "Merci de prévenir les camarades absents.",
                'cibles' => [['classe', 'L2A'], ['classe', 'L2B']],
                'piece' => null,
                'jours' => 2,
            ],
            [
                'titre' => 'Absence de l\'enseignant de 10h',
                'categorie' => 'absence',
                'statut' => 'publiee',
                'auteur' => 'ENS01',
                'valideur' => null,
                'contenu' => "L'enseignant du cours de 10h ne pourra pas assurer la séance d'aujourd'hui. "
                    . "Le cours sera rattrapé samedi à 8h.",
                'cibles' => [['niveau', '1']],
                'piece' => null,
                'jours' => 1,
            ],
            [
                'titre' => 'Rappel : remettre le dossier d\'inscription demain',
                'categorie' => 'rappel',
                'statut' => 'publiee',
                'auteur' => 'PRES01',
                'valideur' => null,
                'contenu' => "Rappel : le dossier d'inscription complet doit être remis demain au plus tard. "
                    . "Pensez à la photo d'identité et à la copie du relevé de notes.",
                'cibles' => [['classe', 'SE3A'], ['classe', 'SE3B'], ['classe', 'SE3C']],
                'piece' => null,
                'jours' => 1,
            ],
            [
                'titre' => 'Réunion du personnel jeudi à 15h',
                'categorie' => 'communique',
                'statut' => 'publiee',
                'auteur' => 'DAA01',
                'valideur' => 'REP01',
                'contenu' => "Réunion générale du personnel jeudi à 15h en salle des conférences. "
                    . "L'ordre du jour sera communiqué sur place.",
                'cibles' => [['personnel', 'personnel']],
                'piece' => null,
                'jours' => 3,
            ],
            [
                'titre' => 'Communiqué : règlement intérieur de l\'école',
                'categorie' => 'communique',
                'statut' => 'soumise',
                'auteur' => 'ENS01',
                'valideur' => null,
                'contenu' => "Le règlement intérieur rappelle les obligations de ponctualité, de tenue vestimentaire "
                    . "et de respect des espaces de travail. Il sera affiché à l'entrée du bâtiment.",
                'cibles' => [['ecole', 'toutes']],
                'piece' => null,
                'jours' => 0,
            ],
            [
                'titre' => 'Séance de rattrapage du cours de algorithmique',
                'categorie' => 'rappel',
                'statut' => 'rejettee',
                'auteur' => 'ENS01',
                'valideur' => 'REP01',
                'motif_rejet' => "Précisez la date, l'heure et la salle, puis renvoyez la demande.",
                'contenu' => "Une séance de rattrapage est prévue pour le cours d'algorithmique.",
                'cibles' => [['niveau', '2']],
                'piece' => null,
                'jours' => 4,
            ],
            [
                'titre' => 'Projet de voyage d\'étude (brouillon)',
                'categorie' => 'communique',
                'statut' => 'brouillon',
                'auteur' => 'PRES01',
                'valideur' => null,
                'contenu' => "Idée en cours d'écriture : organisation d'un voyage d'étude. "
                    . "À compléter avec les dates et le budget.",
                'cibles' => [['ecole', 'toutes']],
                'piece' => null,
                'jours' => 0,
            ],
        ];

        foreach ($annonces as $donnee) {
            $auteur = User::where('matricule', $donnee['auteur'])->first();
            if ($auteur === null) {
                continue;
            }

            $valideur = $donnee['valideur'] ? User::where('matricule', $donnee['valideur'])->first() : null;
            $date = now()->subDays($donnee['jours'])->subHours(rand(1, 8));

            $annonce = Annonce::updateOrCreate(
                ['titre' => $donnee['titre']],
                [
                    'contenu' => $donnee['contenu'],
                    'categorie' => $donnee['categorie'],
                    'statut' => $donnee['statut'],
                    'auteur_id' => $auteur->id,
                    'valideur_id' => $valideur?->id,
                    'motif_rejet' => $donnee['motif_rejet'] ?? null,
                    'soumise_le' => in_array($donnee['statut'], ['soumise', 'publiee', 'rejettee'], true) ? $date : null,
                    'publiee_le' => $donnee['statut'] === 'publiee' ? $date->copy()->addMinutes(45) : null,
                    'traitee_le' => in_array($donnee['statut'], ['publiee', 'rejettee'], true) ? $date->copy()->addMinutes(45) : null,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]
            );

            foreach ($donnee['cibles'] as [$type, $valeur]) {
                Ciblage::updateOrCreate(
                    ['annonce_id' => $annonce->id, 'type' => $type, 'valeur' => $valeur],
                    []
                );
            }

            if ($donnee['piece'] !== null && $donnee['pdf'] !== null) {
                $chemin = 'pieces_jointes/' . $donnee['piece'];
                if (! Storage::disk('public')->exists($chemin)) {
                    Storage::disk('public')->put($chemin, PdfSimple::creer($donnee['pdf'][0], $donnee['pdf'][1]));
                }

                PieceJointe::updateOrCreate(
                    ['annonce_id' => $annonce->id, 'nom_original' => $donnee['piece']],
                    [
                        'chemin' => $chemin,
                        'taille' => Storage::disk('public')->size($chemin),
                        'mime' => 'application/pdf',
                    ]
                );
            }
        }
    }
}
