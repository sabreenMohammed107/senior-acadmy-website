<?php

namespace App\Support;

use DateTimeInterface;
use Symfony\Component\HttpFoundation\Response;

/**
 * Excel (.xlsx) downloads from the admin panel, written by hand so the site needs no spreadsheet package.
 *
 * Unlike CSV this keeps what Excel would otherwise change: columns are wide enough for their content
 * (no "########"), dates are real Excel dates, phone numbers keep their leading 0, and the sheet reads
 * right to left. Every text cell is stored as text, so visitor input can never run as a formula.
 */
class Xlsx
{
    /**
     * @param  array<int, string>  $headings
     * @param  iterable<array<int, mixed>>  $rows  strings, numbers, or dates (DateTimeInterface, shown in Cairo time)
     */
    public static function download(string $filename, array $headings, iterable $rows): Response
    {
        return response(self::build($headings, $rows), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /** The .xlsx file's bytes. */
    public static function build(array $headings, iterable $rows): string
    {
        $widths = array_map(self::width(...), $headings);
        $xmlRows = [self::row(1, $headings, 1)];
        $n = 1;
        foreach ($rows as $row) {
            $n++;
            $row = array_values($row);
            foreach ($row as $i => $value) {
                $widths[$i] = max($widths[$i] ?? 0, $value instanceof DateTimeInterface ? 17 : self::width($value));
            }
            $xmlRows[] = self::row($n, $row);
        }

        $cols = '';
        foreach ($widths as $i => $w) {
            $cols .= '<col min="'.($i + 1).'" max="'.($i + 1).'" width="'.min(max($w + 2, 10), 60).'" customWidth="1"/>';
        }
        $last = self::column(max(count($headings), 1) - 1);

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<dimension ref="A1:'.$last.$n.'"/>'
            .'<sheetViews><sheetView workbookViewId="0" rightToLeft="1">'
            .'<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="18"/>'
            .'<cols>'.$cols.'</cols>'
            .'<sheetData>'.implode('', $xmlRows).'</sheetData>'
            .'<autoFilter ref="A1:'.$last.$n.'"/>'
            .'</worksheet>';

        return self::zip([
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                .'</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                .'</Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<bookViews><workbookView rightToLeft="1"/></bookViews>'
                .'<sheets><sheet name="Senior" sheetId="1" r:id="rId1"/></sheets>'
                .'<definedNames><definedName name="_xlnm._FilterDatabase" localSheetId="0" hidden="1">Senior!$A$1:$'.$last.'$'.$n.'</definedName></definedNames>'
                .'</workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                .'</Relationships>',
            // Styles: 0 normal, 1 heading (bold on grey), 2 date and time.
            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                .'<numFmts count="1"><numFmt numFmtId="164" formatCode="yyyy-mm-dd hh:mm"/></numFmts>'
                .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
                .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFEFEFEF"/></patternFill></fill></fills>'
                .'<borders count="1"><border/></borders>'
                .'<cellStyleXfs count="1"><xf/></cellStyleXfs>'
                .'<cellXfs count="3">'
                .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" applyFont="1" applyFill="1"/>'
                .'<xf numFmtId="164" fontId="0" fillId="0" borderId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="left" vertical="top"/></xf>'
                .'</cellXfs>'
                .'</styleSheet>',
            'xl/worksheets/sheet1.xml' => $sheet,
        ]);
    }

    protected static function row(int $n, array $values, int $style = 0): string
    {
        $cells = '';
        foreach (array_values($values) as $i => $value) {
            $ref = self::column($i).$n;
            if ($value instanceof DateTimeInterface) {
                $cells .= '<c r="'.$ref.'" s="2"><v>'.self::serial($value).'</v></c>';
            } elseif (is_int($value) || is_float($value)) {
                $cells .= '<c r="'.$ref.'"'.($style ? ' s="'.$style.'"' : '').'><v>'.$value.'</v></c>';
            } elseif ($value !== null && $value !== '') {
                $cells .= '<c r="'.$ref.'" t="inlineStr"'.($style ? ' s="'.$style.'"' : '').'><is><t xml:space="preserve">'.self::text($value).'</t></is></c>';
            }
        }

        return '<row r="'.$n.'">'.$cells.'</row>';
    }

    /** A date as Excel's day number, in the time shown to the team (Cairo). */
    protected static function serial(DateTimeInterface $date): string
    {
        $local = local_time($date);

        return (string) round(25569 + ($local->getTimestamp() + $local->getOffset()) / 86400, 6);
    }

    /** Text Excel accepts: escaped, without control characters, within its 32,767 character limit. */
    protected static function text(mixed $value): string
    {
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $value);

        return htmlspecialchars(mb_substr($value, 0, 32000), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /** About how many characters wide a value is (its longest line). */
    protected static function width(mixed $value): int
    {
        $lines = explode("\n", (string) $value);

        return max(array_map(fn ($line) => mb_strwidth($line), $lines));
    }

    /** 0 → A, 25 → Z, 26 → AA. */
    protected static function column(int $i): string
    {
        $name = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $name = chr(65 + ($i - 1) % 26).$name;
        }

        return $name;
    }

    /**
     * A zip archive of the given files, written directly so the PHP zip extension is not needed.
     *
     * @param  array<string, string>  $files
     */
    protected static function zip(array $files): string
    {
        $data = '';
        $central = '';
        $deflate = function_exists('gzdeflate');
        foreach ($files as $name => $content) {
            $crc = crc32($content);
            $packed = $deflate ? gzdeflate($content, 6) : $content;
            $method = $deflate ? 8 : 0;
            // version, flags (bit 11: UTF-8 names), method, time, date (1980-01-01), crc, sizes, name length, extra length
            $header = pack('vvvvvVVVvv', 20, 0x0800, $method, 0, 0x21, $crc, strlen($packed), strlen($content), strlen($name), 0);
            // then: comment length, disk, internal and external attributes, offset of the local header
            $central .= "PK\x01\x02".pack('v', 20).$header.pack('vvvVV', 0, 0, 0, 0, strlen($data)).$name;
            $data .= "PK\x03\x04".$header.$name.$packed;
        }

        return $data.$central."PK\x05\x06".pack('vvvvVVv', 0, 0, count($files), count($files), strlen($central), strlen($data), 0);
    }
}
