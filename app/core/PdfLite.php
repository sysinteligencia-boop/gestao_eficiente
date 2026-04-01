<?php
declare(strict_types=1);

namespace App\Core;

final class PdfLite
{
    public static function makeSimpleReport(string $title, array $lines): string
    {
        $pageWidth = 595.28;
        $pageHeight = 841.89;

        $fontObjId = 4;
        $content = self::buildContentStream($title, $lines, $pageHeight);

        $objects = [];

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[3] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . $pageWidth . ' ' . $pageHeight . '] /Resources << /Font << /F1 ' . $fontObjId . ' 0 R >> >> /Contents 5 0 R >>';
        $objects[$fontObjId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[5] = '<< /Length ' . strlen($content) . ' >>' . "\n" . 'stream' . "\n" . $content . "\n" . 'endstream';

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        $pos = strlen($pdf);

        ksort($objects);
        foreach ($objects as $id => $obj) {
            $offsets[$id] = $pos;
            $chunk = $id . " 0 obj\n" . $obj . "\nendobj\n";
            $pdf .= $chunk;
            $pos += strlen($chunk);
        }

        $xrefPos = $pos;
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n";
        $pdf .= "0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $off = $offsets[$i] ?? 0;
            $pdf .= str_pad((string)$off, 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }

        $pdf .= "trailer\n";
        $pdf .= "<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n";
        $pdf .= $xrefPos . "\n";
        $pdf .= "%%EOF";

        return $pdf;
    }

    private static function buildContentStream(string $title, array $lines, float $pageHeight): string
    {
        $y = $pageHeight - 60;
        $out = "BT\n";
        $out .= "/F1 16 Tf\n";
        $out .= "50 " . $y . " Td\n";
        $out .= "(" . self::escape($title) . ") Tj\n";

        $y -= 28;
        $out .= "/F1 10 Tf\n";
        foreach ($lines as $line) {
            if ($y < 60) {
                break;
            }
            $out .= "50 " . $y . " Td\n";
            $out .= "(" . self::escape((string)$line) . ") Tj\n";
            $y -= 14;
        }

        $out .= "ET";
        return $out;
    }

    private static function escape(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace('(', '\\(', $text);
        $text = str_replace(')', '\\)', $text);
        $text = preg_replace('/[\\x00-\\x08\\x0B\\x0C\\x0E-\\x1F]/', '', $text) ?? $text;
        return $text;
    }
}

