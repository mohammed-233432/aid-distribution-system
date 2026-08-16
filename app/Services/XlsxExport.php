<?php

namespace App\Services;

use DateTimeInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class XlsxExport
{
    public static function download(array $headers, iterable $rows, string $filename, string $sheetName = 'البيانات'): BinaryFileResponse
    {
        $rows = collect($rows)->map(fn ($row) => array_values($row))->values();
        $headers = array_values($headers);
        $lastColumn = self::columnName(count($headers));
        $lastRow = $rows->count() + 1;
        $widths = self::columnWidths($headers, $rows->all());
        $sheetRows = [self::rowXml(1, $headers, true)];
        foreach ($rows as $index => $row) {
            $sheetRows[] = self::rowXml($index + 2, $row);
        }

        $columns = collect($widths)->map(function ($width, $index) {
            $column = $index + 1;

            return '<col min="'.$column.'" max="'.$column.'" width="'.$width.'" customWidth="1"/>';
        })->implode('');
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView rightToLeft="1" workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="20"/><cols>'.$columns.'</cols><sheetData>'.implode('', $sheetRows).'</sheetData>'
            .'<autoFilter ref="A1:'.$lastColumn.$lastRow.'"/><pageMargins left="0.35" right="0.35" top="0.5" bottom="0.5" header="0.2" footer="0.2"/></worksheet>';

        $temporaryBase = tempnam(sys_get_temp_dir(), 'aid-xlsx-');
        if ($temporaryBase === false) {
            throw new \RuntimeException('Unable to create a temporary Excel file.');
        }
        @unlink($temporaryBase);
        $xlsxPath = $temporaryBase.'.xlsx';
        self::writeZip([
            '[Content_Types].xml' => self::contentTypes(),
            '_rels/.rels' => self::rootRelationships(),
            'xl/workbook.xml' => self::workbookXml($sheetName),
            'xl/_rels/workbook.xml.rels' => self::workbookRelationships(),
            'xl/styles.xml' => self::stylesXml(),
            'xl/worksheets/sheet1.xml' => $sheetXml,
        ], $xlsxPath);

        return response()->download($xlsxPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private static function rowXml(int $rowNumber, array $values, bool $header = false): string
    {
        $cells = [];
        foreach (array_values($values) as $index => $value) {
            $reference = self::columnName($index + 1).$rowNumber;
            if ($header) {
                $cells[] = self::stringCell($reference, $value, 1);
            } elseif ($value instanceof DateTimeInterface) {
                $calendarDate = new \DateTimeImmutable($value->format('Y-m-d'), new \DateTimeZone('UTC'));
                $excelEpoch = new \DateTimeImmutable('1899-12-30', new \DateTimeZone('UTC'));
                $excelDate = (int) $excelEpoch->diff($calendarDate)->format('%a');
                $cells[] = '<c r="'.$reference.'" s="2"><v>'.$excelDate.'</v></c>';
            } elseif (is_int($value) || is_float($value)) {
                $cells[] = '<c r="'.$reference.'" s="3"><v>'.$value.'</v></c>';
            } else {
                $cells[] = self::stringCell($reference, $value ?? '', 4);
            }
        }

        return '<row r="'.$rowNumber.'" ht="'.($header ? '26' : '21').'" customHeight="1">'.implode('', $cells).'</row>';
    }

    private static function stringCell(string $reference, mixed $value, int $style): string
    {
        $text = self::xml((string) $value);

        return '<c r="'.$reference.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.$text.'</t></is></c>';
    }

    private static function columnWidths(array $headers, array $rows): array
    {
        $widths = array_map(fn ($header) => mb_strlen((string) $header) + 3, $headers);
        foreach (array_slice($rows, 0, 250) as $row) {
            foreach ($row as $index => $value) {
                $length = $value instanceof DateTimeInterface ? 12 : mb_strlen((string) $value) + 2;
                $widths[$index] = max($widths[$index] ?? 10, $length);
            }
        }

        return array_map(fn ($width) => min(36, max(10, $width)), $widths);
    }

    private static function columnName(int $number): string
    {
        $name = '';
        while ($number > 0) {
            $number--;
            $name = chr(65 + ($number % 26)).$name;
            $number = intdiv($number, 26);
        }

        return $name;
    }

    private static function xml(string $value): string
    {
        $value = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $value) ?? '';

        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Write a standards-compliant ZIP container without relying on PharData.
     *
     * PharData writes ZIP local headers with version-needed set to zero and
     * adds Unix metadata fields. Microsoft Excel treats those XLSX containers
     * as damaged even though generic archive readers can extract them.
     *
     * @param  array<string, string>  $entries
     */
    private static function writeZip(array $entries, string $path): void
    {
        $handle = fopen($path, 'wb');
        if ($handle === false) {
            throw new \RuntimeException('Unable to create the Excel file.');
        }

        [$dosTime, $dosDate] = self::dosTimestamp();
        $centralDirectory = '';
        $offset = 0;

        try {
            foreach ($entries as $name => $contents) {
                $compressed = gzdeflate($contents, 6);
                if ($compressed === false) {
                    throw new \RuntimeException('Unable to compress the Excel file.');
                }

                $crc = (int) sprintf('%u', crc32($contents));
                $compressedSize = strlen($compressed);
                $uncompressedSize = strlen($contents);
                $nameLength = strlen($name);
                $localHeader = pack(
                    'VvvvvvVVVvv',
                    0x04034b50,
                    20,
                    0,
                    8,
                    $dosTime,
                    $dosDate,
                    $crc,
                    $compressedSize,
                    $uncompressedSize,
                    $nameLength,
                    0,
                );
                $localRecord = $localHeader.$name.$compressed;
                self::writeAll($handle, $localRecord);

                $centralDirectory .= pack(
                    'VvvvvvvVVVvvvvvVV',
                    0x02014b50,
                    20,
                    20,
                    0,
                    8,
                    $dosTime,
                    $dosDate,
                    $crc,
                    $compressedSize,
                    $uncompressedSize,
                    $nameLength,
                    0,
                    0,
                    0,
                    0,
                    0,
                    $offset,
                ).$name;
                $offset += strlen($localRecord);
            }

            self::writeAll($handle, $centralDirectory);
            self::writeAll($handle, pack(
                'VvvvvVVv',
                0x06054b50,
                0,
                0,
                count($entries),
                count($entries),
                strlen($centralDirectory),
                $offset,
                0,
            ));
        } catch (\Throwable $exception) {
            fclose($handle);
            @unlink($path);

            throw $exception;
        }

        if (! fclose($handle)) {
            @unlink($path);
            throw new \RuntimeException('Unable to finalize the Excel file.');
        }
    }

    /** @param resource $handle */
    private static function writeAll($handle, string $contents): void
    {
        $length = strlen($contents);
        $written = 0;
        while ($written < $length) {
            $bytes = fwrite($handle, substr($contents, $written));
            if ($bytes === false || $bytes === 0) {
                throw new \RuntimeException('Unable to write the Excel file.');
            }
            $written += $bytes;
        }
    }

    /** @return array{int, int} */
    private static function dosTimestamp(): array
    {
        $now = getdate();
        $year = max(1980, (int) $now['year']);
        $time = ((int) $now['hours'] << 11) | ((int) $now['minutes'] << 5) | intdiv((int) $now['seconds'], 2);
        $date = (($year - 1980) << 9) | ((int) $now['mon'] << 5) | (int) $now['mday'];

        return [$time, $date];
    }

    private static function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>';
    }

    private static function rootRelationships(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    }

    private static function workbookRelationships(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>';
    }

    private static function workbookXml(string $sheetName): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="'.self::xml(mb_substr($sheetName, 0, 31)).'" sheetId="1" r:id="rId1"/></sheets></workbook>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="1"><numFmt numFmtId="164" formatCode="yyyy-mm-dd"/></numFmts><fonts count="2"><font><sz val="11"/><name val="Arial"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Arial"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF0B7B65"/></patternFill></fill></fills><borders count="2"><border/><border><left style="thin"><color rgb="FFDCE8E3"/></left><right style="thin"><color rgb="FFDCE8E3"/></right><top style="thin"><color rgb="FFDCE8E3"/></top><bottom style="thin"><color rgb="FFDCE8E3"/></bottom></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="5"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" readingOrder="2"/></xf><xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" readingOrder="2" wrapText="1"/></xf></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0"/></cellStyles></styleSheet>';
    }
}
