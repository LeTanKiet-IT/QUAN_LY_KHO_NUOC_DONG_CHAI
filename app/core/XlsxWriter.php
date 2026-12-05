<?php
/**
 * Trình tạo tệp Excel (.xlsx) đơn giản, không cần Composer.
 * Cần extension zip của PHP (XAMPP bật sẵn). Dùng cho FR10 - Xuất file báo cáo.
 */
class XlsxWriter
{
    private static function esc(string $s): string
    {
        $s = (string)preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $s);
        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /** Tên cột Excel: 0 => A, 25 => Z, 26 => AA */
    private static function col(int $i): string
    {
        $s = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) { $s = chr(65 + ($i - 1) % 26) . $s; }
        return $s;
    }

    /**
     * @param string $path    nơi ghi tệp .xlsx
     * @param array  $columns [['label'=>..., 'w'=>độ rộng ký tự, 'type'=>'text'|'num'], ...]
     * @param array  $rows    mảng các mảng giá trị (số thì truyền float/int để Excel tính toán được)
     * @param string[] $meta  các dòng thông tin dưới tiêu đề
     */
    public function save(string $path, string $sheetName, string $title, array $meta, array $columns, array $rows): void
    {
        if (!class_exists('ZipArchive')) { throw new RuntimeException('PHP chưa bật extension zip.'); }
        $sheetName = trim((string)preg_replace('/[\[\]:*?\/\\\\]/u', ' ', $sheetName));
        $sheetName = mb_substr($sheetName === '' ? 'Bao cao' : $sheetName, 0, 31);

        $nc = count($columns);
        $r = 1;
        $xml = '';
        // Tiêu đề
        $xml .= '<row r="' . $r . '" ht="24" customHeight="1"><c r="A' . $r . '" s="1" t="inlineStr"><is><t>' . self::esc($title) . '</t></is></c></row>';
        $r++;
        foreach ($meta as $m) {
            $xml .= '<row r="' . $r . '"><c r="A' . $r . '" s="2" t="inlineStr"><is><t xml:space="preserve">' . self::esc($m) . '</t></is></c></row>';
            $r++;
        }
        $r++; // dòng trống
        $headerRow = $r;
        $xml .= '<row r="' . $r . '" ht="30" customHeight="1">';
        foreach ($columns as $i => $c) {
            $xml .= '<c r="' . self::col($i) . $r . '" s="3" t="inlineStr"><is><t>' . self::esc($c['label']) . '</t></is></c>';
        }
        $xml .= '</row>';
        $r++;
        $first = $r;
        foreach ($rows as $row) {
            $xml .= '<row r="' . $r . '">';
            foreach ($columns as $i => $c) {
                $v = $row[$i] ?? null;
                $ref = self::col($i) . $r;
                if (($c['type'] ?? 'text') === 'num' && $v !== null && $v !== '' && is_numeric($v)) {
                    $xml .= '<c r="' . $ref . '" s="5"><v>' . (0 + $v) . '</v></c>';
                } elseif ($v === null || $v === '') {
                    $xml .= '<c r="' . $ref . '" s="4"/>';
                } else {
                    $xml .= '<c r="' . $ref . '" s="4" t="inlineStr"><is><t xml:space="preserve">' . self::esc((string)$v) . '</t></is></c>';
                }
            }
            $xml .= '</row>';
            $r++;
        }
        $last = max($first, $r - 1);

        $cols = '';
        foreach ($columns as $i => $c) {
            $cols .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . (float)($c['w'] ?? 14) . '" customWidth="1"/>';
        }
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0" showGridLines="0"><pane ySplit="' . $headerRow . '" topLeftCell="A' . ($headerRow + 1) . '" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols>' . $cols . '</cols>'
            . '<sheetData>' . $xml . '</sheetData>'
            . ($rows ? '<autoFilter ref="A' . $headerRow . ':' . self::col($nc - 1) . $last . '"/>' : '')
            . '<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>'
            . '<pageSetup paperSize="9" orientation="landscape" fitToHeight="0"/>'
            . '</worksheet>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0.00"/></numFmts>'
            . '<fonts count="4">'
            . '<font><sz val="10"/><name val="Arial"/></font>'
            . '<font><b/><sz val="15"/><color rgb="FF0F264D"/><name val="Arial"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF4A5568"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF1A2E52"/><name val="Arial"/></font>'
            . '</fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDCE8FA"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFC0C7D4"/></left><right style="thin"><color rgb="FFC0C7D4"/></right><top style="thin"><color rgb="FFC0C7D4"/></top><bottom style="thin"><color rgb="FFC0C7D4"/></bottom><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="6">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment vertical="top"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Không tạo được tệp Excel.');
        }
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::esc($sheetName) . '" sheetId="1" r:id="rId1"/></sheets>'
            . ($rows ? '<definedNames><definedName name="_xlnm._FilterDatabase" localSheetId="0" hidden="1">\'' . str_replace("'", "''", self::esc($sheetName)) . '\'!$A$' . $headerRow . ':$' . self::col($nc - 1) . '$' . $last . '</definedName></definedNames>' : '')
            . '</workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        if (!$zip->close()) { throw new RuntimeException('Không ghi được tệp Excel.'); }
    }
}
