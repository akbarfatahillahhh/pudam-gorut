<?php

namespace App\Libraries;

use ZipArchive;

/**
 * Penulis XLSX minimal tanpa dependensi (hanya ekstensi zip).
 *
 * Cukup untuk ekspor tabel laporan: beberapa sheet, baris sel teks/angka,
 * merge sel, lebar kolom, dan gaya tebal/border/rata tengah.
 *
 * Format angka memakai style index:
 *   0 = default, 1 = tebal, 2 = border, 3 = tebal + border + center,
 *   4 = angka 2 desimal, 5 = angka 4 desimal, 6 = persen 2 desimal,
 *   7 = teks rata kanan, 8 = angka 2 desimal tebal (total), 9 = tebal + border.
 */
class XlsxWriter
{
    private array $sheets = [];

    public function addSheet(string $name): int
    {
        $this->sheets[] = [
            'name'   => $name,
            'rows'   => [],
            'merges' => [],
            'widths' => [],
        ];

        return count($this->sheets) - 1;
    }

    /**
     * Tambah baris. Nilai sel: skalar, atau array ['v'=>nilai,'s'=>style].
     */
    public function addRow(int $sheet, array $cells, float $height = 15): void
    {
        $this->sheets[$sheet]['rows'][] = ['cells' => $cells, 'height' => $height];
    }

    public function merge(int $sheet, string $range): void
    {
        $this->sheets[$sheet]['merges'][] = $range;
    }

    public function setWidth(int $sheet, int $col, float $width): void
    {
        $this->sheets[$sheet]['widths'][$col] = $width;
    }

    public static function colName(int $col): string
    {
        $name = '';
        $col++;
        while ($col > 0) {
            $mod  = ($col - 1) % 26;
            $name = chr(65 + $mod) . $name;
            $col  = (int) (($col - 1) / 26);
        }
        return $name;
    }

    private static function esc(string $s): string
    {
        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function sheetXml(array $sheet): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';

        if (! empty($sheet['widths'])) {
            $xml .= '<cols>';
            foreach ($sheet['widths'] as $col => $width) {
                $n = $col + 1;
                $xml .= '<col min="' . $n . '" max="' . $n . '" width="' . $width . '" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';
        foreach ($sheet['rows'] as $r => $row) {
            $rowNum = $r + 1;
            $xml .= '<row r="' . $rowNum . '" ht="' . $row['height'] . '" customHeight="1">';

            foreach (array_values($row['cells']) as $c => $cell) {
                $ref = self::colName($c) . $rowNum;
                $val = $cell;
                $sty = 0;

                if (is_array($cell)) {
                    $val = $cell['v'] ?? null;
                    $sty = (int) ($cell['s'] ?? 0);
                }

                if ($val === null || $val === '') {
                    if ($sty > 0) {
                        $xml .= '<c r="' . $ref . '" s="' . $sty . '"/>';
                    }
                    continue;
                }

                if (is_int($val) || is_float($val)) {
                    $xml .= '<c r="' . $ref . '" s="' . $sty . '"><v>' . $val . '</v></c>';
                } else {
                    $xml .= '<c r="' . $ref . '" s="' . $sty . '" t="inlineStr"><is><t xml:space="preserve">'
                        . self::esc((string) $val) . '</t></is></c>';
                }
            }

            $xml .= '</row>';
        }
        $xml .= '</sheetData>';

        if (! empty($sheet['merges'])) {
            $xml .= '<mergeCells count="' . count($sheet['merges']) . '">';
            foreach ($sheet['merges'] as $range) {
                $xml .= '<mergeCell ref="' . $range . '"/>';
            }
            $xml .= '</mergeCells>';
        }

        $xml .= '</worksheet>';
        return $xml;
    }

    private function stylesXml(): string
    {
        $thin = '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/></border>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="10"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><name val="Arial"/></font>'
            . '</fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>' . $thin . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="0.0000"/></numFmts>'
            . '<cellXfs count="10">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="4" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/>'
            . '<xf numFmtId="10" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyAlignment="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="4" fontId="1" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"/>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    /**
     * @return string isi file xlsx
     */
    public function toString(): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::OVERWRITE | ZipArchive::CREATE);

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';

        $wbSheets  = '';
        $wbRels    = '';
        foreach ($this->sheets as $i => $sheet) {
            $n = $i + 1;
            $contentTypes .= '<Override PartName="/xl/worksheets/sheet' . $n . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $wbSheets .= '<sheet name="' . self::esc($sheet['name']) . '" sheetId="' . $n . '" r:id="rId' . $n . '"/>';
            $wbRels .= '<Relationship Id="rId' . $n . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $n . '.xml"/>';
            $zip->addFromString('xl/worksheets/sheet' . $n . '.xml', $this->sheetXml($sheet));
        }
        $contentTypes .= '</Types>';

        $wbRels .= '<Relationship Id="rId' . (count($this->sheets) + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $wbSheets . '</sheets></workbook>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $wbRels . '</Relationships>');
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->close();

        $content = file_get_contents($tmp);
        @unlink($tmp);

        return $content;
    }
}
