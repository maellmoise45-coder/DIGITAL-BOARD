<?php
/**
 * Genere des fichiers Excel (.xlsx) pour la mise a jour de la base
 * de DIGITAL-BOARD, sans paquet externe (ZipArchive + XML only).
 *
 * Colonnes calques sur l'import de l'application (UC12) :
 *   matricule, nom, prenom, email, niveau, classe, filiere
 * + une colonne "remarque" ignoree par l'import.
 */

/* --------------------------------------------------------------------- */
/* Ecriture .xlsx                                                        */
/* --------------------------------------------------------------------- */

function xmlEchapper(string $t): string
{
    return htmlspecialchars($t, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function lettreColonne(int $i): string   // 1 -> A, 27 -> AA
{
    $s = '';
    while ($i > 0) {
        $m = ($i - 1) % 26;
        $s = chr(65 + $m) . $s;
        $i = intdiv($i - 1, 26);
    }

    return $s;
}

/**
 * @param  string     $chemin   fichier .xlsx a creer
 * @param  string     $feuille  nom de la feuille
 * @param  array<int, array<int, mixed>> $lignes  tableau de lignes (ligne 1 = en-tetes)
 * @param  array<int, int> $largeurs  largeur des colonnes en caracteres
 */
function ecrireXlsx(string $chemin, string $feuille, array $lignes, array $largeurs = []): void
{
    if (file_exists($chemin)) {
        unlink($chemin);
    }

    $zip = new ZipArchive();
    if ($zip->open($chemin, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException('Impossible de creer le fichier ' . $chemin);
    }

    /* --- [Content_Types].xml --- */
    $zip->addFromString('[Content_Types].xml', <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
<Default Extension="xml" ContentType="application/xml"/>
<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>
XML);

    /* --- _rels/.rels --- */
    $zip->addFromString('_rels/.rels', <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML);

    /* --- xl/workbook.xml --- */
    $nomFeuille = xmlEchapper($feuille);
    $zip->addFromString('xl/workbook.xml', <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
<sheets><sheet name="{$nomFeuille}" sheetId="1" r:id="rId1"/></sheets>
</workbook>
XML);

    /* --- xl/_rels/workbook.xml.rels --- */
    $zip->addFromString('xl/_rels/workbook.xml.rels', <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML);

    /* --- xl/styles.xml : 0 = normal, 1 = en-tete bleu, 2 = alerte --- */
    $zip->addFromString('xl/styles.xml', <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
<fonts count="4">
<font><sz val="11"/><name val="Calibri"/></font>
<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
<font><b/><sz val="11"/><color rgb="FFC00000"/><name val="Calibri"/></font>
<font><b/><sz val="11"/><color rgb="FF2F5496"/><name val="Calibri"/></font>
</fonts>
<fills count="4">
<fill><patternFill patternType="none"/></fill>
<fill><patternFill patternType="gray125"/></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FF2F5496"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FFFFF2CC"/><bgColor indexed="64"/></patternFill></fill>
</fills>
<borders count="2">
<border><left/><right/><top/><bottom/><diagonal/></border>
<border><left style="thin"><color rgb="FFBFBFBF"/></left><right style="thin"><color rgb="FFBFBFBF"/></right><top style="thin"><color rgb="FFBFBFBF"/></top><bottom style="thin"><color rgb="FFBFBFBF"/></bottom><diagonal/></border>
</borders>
<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
<cellXfs count="5">
<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>
<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>
<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>
<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
</cellXfs>
<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>
</styleSheet>
XML);

    /* --- xl/worksheets/sheet1.xml --- */
    $cols = '';
    foreach ($largeurs as $num => $largeur) {
        $cols .= '<col min="' . $num . '" max="' . $num . '" width="' . $largeur . '" customWidth="1"/>';
    }

    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . ($cols !== '' ? '<cols>' . $cols . '</cols>' : '')
        . '<sheetData>';

    foreach ($lignes as $r => $ligne) {
        $numeroLigne = $r + 1;
        $entete = ($r === 0);
        $xml .= '<row r="' . $numeroLigne . '">';
        foreach ($ligne as $c => $valeur) {
            $ref = lettreColonne($c + 1) . $numeroLigne;
            $style = $entete ? 1 : 0;
            if (! $entete && is_string($valeur) && $valeur !== '' && $valeur[0] === '!') {
                $valeur = substr($valeur, 1);   // "!..." = cellule en alerte
                $style = 2;
            }
            if (is_int($valeur) || is_float($valeur)) {
                $xml .= '<c r="' . $ref . '" s="' . $style . '"><v>' . $valeur . '</v></c>';
            } else {
                $xml .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                    . xmlEchapper((string) $valeur) . '</t></is></c>';
            }
        }
        $xml .= '</row>';
    }

    $xml .= '</sheetData></worksheet>';
    $zip->addFromString('xl/worksheets/sheet1.xml', $xml);

    $zip->close();
}

/* --------------------------------------------------------------------- */
/* Utilitaires de donnees                                                 */
/* --------------------------------------------------------------------- */

/** Adresse e-mail proposee : prenom.nom@iaicameroun.com (sans accents). */
function emailPropose(string $prenom, string $nom, string $matricule, array $dejaVus): string
{
    $nettoyer = function (string $mot): string {
        $mot = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $mot) ?: $mot;
        $mot = strtolower($mot);
        $mot = preg_replace('/[^a-z0-9]+/', '.', $mot);

        return trim($mot, '.');
    };

    $base = $nettoyer($prenom) . '.' . $nettoyer($nom);
    $email = $base . '@iaicameroun.com';

    $i = 2;
    while (isset($dejaVus[strtolower($email)])) {
        $email = $base . $i . '@iaicameroun.com';
        $i++;
    }

    return $email;
}
