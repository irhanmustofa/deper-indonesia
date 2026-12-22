<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

class SimpleXlsx
{
    /**
     * Create a valid .xlsx file with optional header styling and column widths.
     *
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, float|int>  $colWidths
     */
    public static function create(string $filePath, array $rows, array $colWidths = []): void
    {
        $dir = dirname($filePath);
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('Gagal membuat direktori template: ' . $dir);
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file template Excel.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::rootRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheetXml($rows, $colWidths));

        $zip->close();
    }

    /**
     * Read the first worksheet of an .xlsx file into a 2D array of string values.
     *
     * @return array<int, array<int, string>>
     */
    public static function read(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('File Excel tidak valid atau rusak.');
        }

        try {
            $sharedStrings = self::readSharedStrings($zip);
            $dateStyleIndexes = self::readDateStyleIndexes($zip);
            $sheetXml = self::findFirstSheetXml($zip);

            if ($sheetXml === null) {
                throw new RuntimeException('Worksheet tidak ditemukan di dalam file Excel.');
            }

            $xml = @simplexml_load_string($sheetXml);
            if ($xml === false) {
                throw new RuntimeException('Gagal membaca isi worksheet Excel.');
            }

            $namespaces = $xml->getNamespaces(true);
            $mainNs = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
            $sheet = $xml->children($mainNs);

            if (!isset($sheet->sheetData)) {
                return [];
            }

            $rows = [];
            foreach ($sheet->sheetData->row as $rowNode) {
                $rowData = [];
                $maxCol = -1;

                foreach ($rowNode->c as $cell) {
                    $attrs = $cell->attributes();
                    $ref = (string) ($attrs['r'] ?? '');
                    $colIndex = $ref !== '' ? self::columnLettersToIndex($ref) : ($maxCol + 1);
                    $type = (string) ($attrs['t'] ?? '');
                    $styleIdx = isset($attrs['s']) ? (int) $attrs['s'] : -1;

                    $value = '';
                    if ($type === 's') {
                        $idx = (int) ((string) $cell->v);
                        $value = $sharedStrings[$idx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        if (isset($cell->is->t)) {
                            $value = (string) $cell->is->t;
                        } elseif (isset($cell->is->r)) {
                            foreach ($cell->is->r as $run) {
                                $value .= (string) $run->t;
                            }
                        }
                    } elseif ($type === 'str' || $type === 'b' || $type === 'e') {
                        $value = (string) $cell->v;
                    } else {
                        $raw = (string) $cell->v;
                        if ($raw !== '' && is_numeric($raw) && $styleIdx >= 0 && isset($dateStyleIndexes[$styleIdx])) {
                            $value = self::excelSerialToDate((float) $raw);
                        } else {
                            $value = $raw;
                        }
                    }

                    $rowData[$colIndex] = trim($value);
                    if ($colIndex > $maxCol) {
                        $maxCol = $colIndex;
                    }
                }

                if ($maxCol >= 0) {
                    $normalized = [];
                    for ($i = 0; $i <= $maxCol; $i++) {
                        $normalized[] = $rowData[$i] ?? '';
                    }
                    $rows[] = $normalized;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    public static function excelSerialToDate(float $serial): string
    {
        $days = (int) floor($serial);
        // Excel epoch starts 1899-12-30 (accounting for Excel's 1900 leap year bug)
        $timestamp = mktime(0, 0, 0, 12, 30 + $days, 1899);
        return date('Y-m-d', $timestamp);
    }

    /**
     * @return array<int, string>
     */
    private static function readSharedStrings(ZipArchive $zip): array
    {
        $content = $zip->getFromName('xl/sharedStrings.xml');
        if ($content === false) {
            return [];
        }

        $xml = @simplexml_load_string($content);
        if ($xml === false) {
            return [];
        }

        $namespaces = $xml->getNamespaces(true);
        $mainNs = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $root = $xml->children($mainNs);

        $strings = [];
        foreach ($root->si as $si) {
            if (isset($si->t)) {
                $strings[] = (string) $si->t;
            } elseif (isset($si->r)) {
                $text = '';
                foreach ($si->r as $run) {
                    $text .= (string) $run->t;
                }
                $strings[] = $text;
            } else {
                $strings[] = '';
            }
        }

        return $strings;
    }

    /**
     * Identify cell style indexes that correspond to Excel date formats.
     *
     * @return array<int, bool>
     */
    private static function readDateStyleIndexes(ZipArchive $zip): array
    {
        $content = $zip->getFromName('xl/styles.xml');
        if ($content === false) {
            return [];
        }

        $xml = @simplexml_load_string($content);
        if ($xml === false) {
            return [];
        }

        $namespaces = $xml->getNamespaces(true);
        $mainNs = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $root = $xml->children($mainNs);

        $customDateNumFmts = [];
        if (isset($root->numFmts)) {
            foreach ($root->numFmts->numFmt as $nf) {
                $attrs = $nf->attributes();
                $id = (int) ($attrs['numFmtId'] ?? 0);
                $code = strtolower((string) ($attrs['formatCode'] ?? ''));
                if (preg_match('/[ymd]/', $code)) {
                    $customDateNumFmts[$id] = true;
                }
            }
        }

        $dateStyleIndexes = [];
        if (isset($root->cellXfs)) {
            $idx = 0;
            foreach ($root->cellXfs->xf as $xf) {
                $attrs = $xf->attributes();
                $numFmtId = (int) ($attrs['numFmtId'] ?? 0);
                if (($numFmtId >= 14 && $numFmtId <= 22) || isset($customDateNumFmts[$numFmtId])) {
                    $dateStyleIndexes[$idx] = true;
                }
                $idx++;
            }
        }

        return $dateStyleIndexes;
    }

    private static function findFirstSheetXml(ZipArchive $zip): ?string
    {
        $direct = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($direct !== false) {
            return $direct;
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (is_string($name) && preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                $content = $zip->getFromIndex($i);
                return $content !== false ? $content : null;
            }
        }

        return null;
    }

    private static function columnLettersToIndex(string $cellRef): int
    {
        preg_match('/^([A-Z]+)/i', $cellRef, $matches);
        $letters = strtoupper($matches[1] ?? 'A');
        $index = 0;
        $length = strlen($letters);
        for ($i = 0; $i < $length; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }

    private static function indexToColumnLetters(int $index): string
    {
        $letters = '';
        $num = $index + 1;
        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $letters = chr(65 + $mod) . $letters;
            $num = intdiv($num - $mod, 26);
        }
        return $letters;
    }

    private static function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Template Import Product" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1E293B"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEEF2FF"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left/><right/><top/><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    /**
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, float|int>  $colWidths
     */
    private static function sheetXml(array $rows, array $colWidths): string
    {
        $colsXml = '';
        if ($colWidths !== []) {
            $colsXml = '<cols>';
            foreach ($colWidths as $idx => $width) {
                $colNum = $idx + 1;
                $colsXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';
        }

        $sheetDataXml = '<sheetData>';
        foreach ($rows as $rowIdx => $row) {
            $rowNum = $rowIdx + 1;
            $styleAttr = $rowIdx === 0 ? ' s="1"' : '';
            $sheetDataXml .= '<row r="' . $rowNum . '">';
            foreach ($row as $colIdx => $cellValue) {
                $cellRef = self::indexToColumnLetters($colIdx) . $rowNum;
                $escaped = self::xmlEscape((string) ($cellValue ?? ''));
                $sheetDataXml .= '<c r="' . $cellRef . '" t="inlineStr"' . $styleAttr . '><is><t>' . $escaped . '</t></is></c>';
            }
            $sheetDataXml .= '</row>';
        }
        $sheetDataXml .= '</sheetData>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . $sheetDataXml
            . '</worksheet>';
    }
}
