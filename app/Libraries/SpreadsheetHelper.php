<?php

namespace App\Libraries;

use ZipArchive;

class SpreadsheetHelper
{
    /**
     * Prevents CSV/Excel formula injection (=, +, -, @ at start of cell).
     */
    public static function sanitizeFormulaCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }
        return $value;
    }

    /**
     * Parses a CSV file (auto-detects comma or semicolon delimiter and strips UTF-8 BOM).
     *
     * @return list<list<string>>
     */
    public static function parseCsv(string $filePath): array
    {
        $rows = [];
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            return $rows;
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return $rows;
        }
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $lineNum = 0;
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if ($lineNum === 0 && isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
            }
            $rows[] = array_map(static fn ($v): string => trim((string) $v), $data);
            $lineNum++;
        }
        fclose($handle);
        return $rows;
    }

    /**
     * Parses an Excel .xlsx file using native PHP ZipArchive + SimpleXML (XXE-safe).
     *
     * @return list<list<string>>
     */
    public static function parseXlsx(string $filePath): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new \RuntimeException('Ekstensi PHP ZipArchive tidak tersedia untuk membaca .xlsx. Gunakan format .csv.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('File Excel (.xlsx) tidak valid atau rusak.');
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $xml = simplexml_load_string($ssXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
            if ($xml !== false && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new \RuntimeException('Sheet pertama tidak ditemukan di dalam file .xlsx.');
        }

        $sheet = simplexml_load_string($sheetXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        if ($sheet === false || ! isset($sheet->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $row) {
            $rowCells = [];
            $maxCol = -1;
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $colLetters = preg_replace('/[^A-Z]/', '', strtoupper($ref));
                $colIndex = self::colLettersToIndex($colLetters);
                $maxCol = max($maxCol, $colIndex);

                $type = (string) $cell['t'];
                $val  = '';
                if ($type === 's') {
                    $idx = (int) ($cell->v ?? -1);
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }
                $rowCells[$colIndex] = trim($val);
            }

            if ($maxCol >= 0) {
                $normalized = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $normalized[] = $rowCells[$i] ?? '';
                }
                $rows[] = $normalized;
            }
        }

        return $rows;
    }

    private static function colLettersToIndex(string $letters): int
    {
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $index - 1);
    }
}
