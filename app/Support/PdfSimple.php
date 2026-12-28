<?php

namespace App\Support;

/**
 * Fabrique un petit fichier PDF valide, sans dependance externe.
 * Sert aux pieces jointes de demonstration.
 */
final class PdfSimple
{
    /** @param array<int,string> $paragraphes */
    public static function creer(string $titre, array $paragraphes): string
    {
        $lignes = [];
        $lignes[] = 'BT /F1 18 Tf 50 790 Td (' . self::echapper($titre) . ') Tj ET';
        $y = 755;
        foreach ($paragraphes as $paragraphe) {
            foreach (self::decaler($paragraphe, 78) as $ligne) {
                $lignes[] = 'BT /F1 11 Tf 50 ' . $y . ' Td (' . self::echapper($ligne) . ') Tj ET';
                $y -= 16;
            }
            $y -= 8;
        }

        $contenu = implode("\n", $lignes);

        $objets = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] '
                . '/Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
            4 => "<< /Length " . strlen($contenu) . " >>\nstream\n" . $contenu . "\nendstream",
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objets as $numero => $corps) {
            $offsets[$numero] = strlen($pdf);
            $pdf .= $numero . " 0 obj\n" . $corps . "\nendobj\n";
        }

        $debutXref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objets) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer\n<< /Size " . (count($objets) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $debutXref . "\n%%EOF";

        return $pdf;
    }

    private static function echapper(string $texte): string
    {
        $texte = self::ascii($texte);
        $texte = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $texte);

        return $texte;
    }

    /** Decoupe un texte en lignes d'environ $largeur caracteres. */
    private static function decaler(string $texte, int $largeur): array
    {
        $mots = preg_split('/\s+/', trim($texte)) ?: [];
        $lignes = [];
        $courante = '';
        foreach ($mots as $mot) {
            if ($courante === '') {
                $courante = $mot;
            } elseif (strlen($courante) + 1 + strlen($mot) <= $largeur) {
                $courante .= ' ' . $mot;
            } else {
                $lignes[] = $courante;
                $courante = $mot;
            }
        }
        if ($courante !== '') {
            $lignes[] = $courante;
        }

        return $lignes;
    }

    /** Les polices standards n'ont pas d'accents : on convertit en ASCII. */
    private static function ascii(string $texte): string
    {
        $table = [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ì' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n', 'ÿ' => 'y',
            'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'À' => 'A', 'Ç' => 'C', 'Ù' => 'U', 'Ô' => 'O',
        ];

        return strtr($texte, $table);
    }
}
