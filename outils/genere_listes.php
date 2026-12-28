<?php
/**
 * Genere les fichiers Excel des listes d'etudiants pour DIGITAL-BOARD.
 *
 *  1. L2G_niveau2.xlsx    : liste reelle lue sur les deux photos (niveau 2)
 *  2. L1G_niveau1.xlsx    : modele vierge (la liste vous sera ajoutee)
 *  3. Niveau3_GL_SR.xlsx  : listes de niveau 3 (GL3A-C et SE3A-C)
 */

require __DIR__ . '/genere_excel.php';

$DOSSIER = __DIR__;
$COLONNES = ['matricule', 'nom', 'prenom', 'email', 'niveau', 'classe', 'filiere', 'remarque'];

/* ===================================================================== */
/* 1. LISTE L2G — niveau 2, classe L2G (relevee sur la fiche de notes)  */
/* ===================================================================== */

// [nom, prenom, matricule, remarque]
$l2g = [
    ['AHANDA BENGONO', 'Geovani', 'GL.CMR.Y1897.2526I', 'matricule à vérifier sur la fiche'],
    ['AKANA PEGOU', 'Dan Strevis', 'SR.CMR.Y005.2526G', ''],
    ['ANDZAMA AKONO', 'Josephé Astride', 'GL.CMR.Y004.2526G', ''],
    ['ATEBA ADINGA', 'Victor Joseph', 'GL.CMR.Y005.2526G', ''],
    ['AWANA ANYAMA', 'Bernard', 'GL.CMR.Y006.2526G', ''],
    ['BANDOLO NGONO', 'Abraham Fabio', 'SR.CMR.Y006.2526G', ''],
    ['BANGA MBIDA', 'Jean Ulrich', 'GL.CMR.Y007.2526G', ''],
    ['BEKOLO', 'Théophile', 'GL.CMR.Y008.2526G', ''],
    ['BOUHOM', 'Ronick Darell', 'SR.CMR.Y010.2526G', ''],
    ['DIKOUME AKONO', 'Lucien Marwin', 'GL.CMR.Y018.2526G', ''],
    ['DIPITA BELLE', 'Armand', 'GL.CMR.Y007.2526G', 'doublon de matricule avec la ligne 7 : à vérifier'],
    ['DOMCHE', 'Érick', 'SR.CMR.Y013.2526G', ''],
    ['DZOKOU', 'Wilfrid Romaric', 'GL.CMR.Y014.2526G', ''],
    ['ESSAMA AMOUGOU', 'Pierre Valentin', 'SR.CMR.Y016.2526I', ''],
    ['ETOUNDI EBALI', 'Stéphane', 'GL.CMR.Y015.2526G', ''],
    ['EYOUMÉ ANDRÉ', 'Emmanuel Junoir', 'GL.CMR.Y016.2526G', ''],
    ['FOKAM FOTUE', 'Merveille', 'GL.CMR.Y018.2526G', 'doublon de matricule avec la ligne 10 : à vérifier'],
    ['GAZI', 'Junoir Julien', 'GL.CMR.Y020.2526G', ''],
    ['KAMGA', 'Dieudonné Franck', 'SR.CMR.Y023.2526I', ''],
    ['KAMGUEM', 'Dieudonné Leboss', 'GL.CMR.Y022.2526G', ''],
    ['KEMOUM', 'Norrel Herman Josué', 'GL.CMR.Y023.2526G', ''],
    ['KENBOU ADJIFACK', 'Brayane', 'SR.CMR.Y024.2526G', ''],
    ['KUETE LONTSI', 'Marivo Phélistin', 'SR.CMR.Y025.2526I', ''],
    ['KUETE SAFFO', 'Brayand', 'SR.CMR.Y025.2526G', ''],
    ['MADOP', 'Marie Valdeze', 'GL.CMR.Y025.2526G', ''],
    ['MAKAMTE', 'Sandra Manuella', 'SR.CMR.Y026.2526G', ''],
    ['MANGWI NDIFOR', 'Sandra', 'GL.CMR.Y008.2526G', 'doublon de matricule avec la ligne 8 : à vérifier'],
    ["MBA'A ADA ESSAME", 'Nina', 'GL.CMR.Y006.2526G', 'doublon de matricule avec la ligne 5 : à vérifier'],
    ['MBENG', 'Jean Christophe Patrick', 'GL.CMR.Y036.2526I', ''],
    ['MEFIRE NJIKAM', 'Hamed', 'GL.CMR.Y028.2526I', ''],
    ['MELI FEUKENG', 'Engevin', 'GL.CMR.Y030.2526G', ''],
    ['MELONG NZOYEM YEMENE', 'Nancy Valérie', 'SR.CMR.Y032.2526G', ''],
    ['MESSI ONANA', 'Arnold Willy', 'GL.CMR.Y034.2526G', ''],
    ['NDZODE MOUAFO', 'Christian', 'GL.CMR.Y041.2526G', ''],
    ['NÉGUIM TCHUEDY', 'Armel', 'GL.CMR.Y042.2526G', ''],
    ['NGO NDJEEDÉ', 'Jeanne', 'GL.CMR.Y044.2526G', ''],
    ['NKOULOU', 'Georges Francois', 'SR.CMR.Y045.2425I', ''],
    ['NNANG METOGO', 'Yann Eddy', 'GL.CMR.Y045.2526G', ''],
    ['NNENGUE EYA', 'Moise Maell Prince', 'GL.CMR.Y046.2526G', ''],
    ['NOLA AWONO', 'Thérèse Arielle', 'SR.CMR.Y048.2425I', ''],
    ['NOLABO TCHOFFO', 'Baulivard', 'SR.CMR.Y047.2526G', ''],
    ['NTONGA NTONGA', 'Dieudonné Gabriel', 'GL.CMR.Y049.2526G', ''],
    ['NZEUKEYO TCHUENTE', 'Harry Williams', 'GL.CMR.Y050.2526G', ''],
    ['OTTOU', 'Mathias Kevin', 'GL.CMR.Y051.2526G', ''],
    ['SONKWÉ MBOUNO', 'Moses', 'SR.CMR.Y053.2526G', ''],
    ['TAGNE TENDJOU', 'Jordan Denzel', 'GL.CMR.Y012.2526G', ''],
    ['TAMEU', 'Bill Clinton', 'GL.CMR.Y011.2526G', ''],
    ['WAPPI WOULA', 'Marie Georges', 'SR.CMR.Y056.2526G', ''],
    ['YONTA FOSSO TCHINDA', 'Lesly Mélissa', 'SR.CMR.Y057.2526G', ''],
    ['ZÈ ABGA', 'Bertin Wilfried', 'GL.CMR.Y058.2526G', ''],
    ['ZEBOU FEZEU', 'Ryan', 'SR.CMR.Y059.2526G', 'ligne 52 de la fiche : doublon exact, une seule ligne conservee'],
];

/* ===================================================================== */
/* 2. NIVEAU 3 — GL (genie logiciel) et SR (systemes et reseaux)        */
/*    Matricules poursuivis a partir de Y060, meme regle que la L2G.    */
/* ===================================================================== */

$noms = ['MBARGA', 'NKOLO', 'TCHINDA', 'ESSOMBA', 'ABENA', 'NGUEMA', 'FOUDA', 'MVOGO',
    'ETOUNDI', 'ONANA', 'MEKONGO', 'SIMO', 'NANA', 'DJOMO', 'KAMGA', 'TCHOUA',
    'MVONDO', 'BANDOLO', 'NDONGO', 'ATANGANA'];
$prenoms = ['Armel', 'Divine', 'Joël', 'Carine', 'Yannick', 'Doris', 'Serge', 'Nadège',
    'Olivier', 'Reine', 'Blaise', 'Chantal', 'Éric', 'Mireille', 'Patrick', 'Sylvie',
    'Hervé', 'Aïcha', 'Fabrice', 'Estelle'];

$classesNiveau3 = [
    ['GL3A', 'GL', 60],
    ['GL3B', 'GL', 66],
    ['GL3C', 'GL', 72],
    ['SE3A', 'SR', 60],
    ['SE3B', 'SR', 66],
    ['SE3C', 'SR', 72],
];

/* ===================================================================== */
/* Construction des feuilles                                             */
/* ===================================================================== */

$emailsVus = [];
$entete = $COLONNES;

/* --- Feuille L2G --- */
$lignesL2G = [$entete];
$matriculesVus = [];
foreach ($l2g as $i => $etudiant) {
    [$nom, $prenom, $matricule, $remarque] = $etudiant;

    // doublon dans le fichier ? on l'signale
    $cle = strtoupper($matricule);
    if (isset($matriculesVus[$cle])) {
        $remarque = 'doublon de matricule avec la ligne ' . $matriculesVus[$cle] . ' : à vérifier';
    } else {
        $matriculesVus[$cle] = $i + 2;   // +2 : ligne Excel (en-tete = 1)
    }

    $email = emailPropose($prenom, $nom, $matricule, $emailsVus);
    $emailsVus[strtolower($email)] = true;

    $lignesL2G[] = [
        $matricule,
        $nom,
        $prenom,
        $email,
        2,
        'L2G',
        'Informatique',
        $remarque !== '' ? '!' . $remarque : '',
    ];
}

ecrireXlsx(
    $DOSSIER . '/L2G_niveau2.xlsx',
    'L2G niveau 2',
    $lignesL2G,
    [22, 26, 24, 34, 8, 9, 14, 46]
);

/* --- Feuille L1G (modele vierge) --- */
ecrireXlsx(
    $DOSSIER . '/L1G_niveau1.xlsx',
    'L1G niveau 1',
    [$entete],
    [22, 26, 24, 34, 8, 9, 14, 46]
);

/* --- Feuille niveau 3 --- */
$lignesN3 = [$entete];
$compteur = 0;
foreach ($classesNiveau3 as [$classe, $prefixe, $depart]) {
    for ($k = 0; $k < 6; $k++) {
        $compteur++;
        $nom = $noms[($compteur - 1) % count($noms)];
        $prenom = $prenoms[($compteur - 1) % count($prenoms)];
        $matricule = sprintf('%s.CMR.Y%03d.2526G', $prefixe, $depart + $k);

        $email = emailPropose($prenom, $nom, $matricule, $emailsVus);
        $emailsVus[strtolower($email)] = true;

        $lignesN3[] = [
            $matricule,
            $nom,
            $prenom,
            $email,
            3,
            $classe,
            $classe[0] === 'G' ? 'Génie logiciel' : 'Systèmes et réseaux',
            '!données fictives de démonstration — à remplacer par la liste réelle',
        ];
    }
}

ecrireXlsx(
    $DOSSIER . '/Niveau3_GL_SR.xlsx',
    'Niveau 3 GL et SR',
    $lignesN3,
    [22, 26, 24, 34, 8, 9, 20, 52]
);

/* ===================================================================== */
/* Rapport a la console                                                  */
/* ===================================================================== */

echo "Fichiers generes dans " . $DOSSIER . " :\n";
foreach (['L2G_niveau2.xlsx', 'L1G_niveau1.xlsx', 'Niveau3_GL_SR.xlsx'] as $f) {
    printf("  %-26s %7s octets\n", $f, number_format(filesize($DOSSIER . '/' . $f), 0, ',', ' '));
}
printf("\nL2G  : %d etudiants (dont %d doublon(s) signale(s))\n",
    count($lignesL2G) - 1,
    count(array_filter($lignesL2G, fn ($l) => is_string($l[7] ?? '') && $l[7] !== '' && $l[7][0] === '!')));
printf("Niv3 : %d etudiants fictifs (6 par classe, 6 classes)\n", count($lignesN3) - 1);
echo "L1G  : modele vierge (en-tetes seuls)\n";
