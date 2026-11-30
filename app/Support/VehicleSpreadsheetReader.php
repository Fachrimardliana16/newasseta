<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use ZipArchive;

final class VehicleSpreadsheetReader
{
    private const HEADER_ALIASES = [
        'license_plate' => 'license_plate',
        'nomor_kendaraan' => 'license_plate',
        'plat' => 'license_plate',
        'plat_nomor' => 'license_plate',
        'nopol' => 'license_plate',
        'owner' => 'owner',
        'pemilik' => 'owner',
        'vehicle_type' => 'vehicle_type',
        'jenis_kendaraan' => 'vehicle_type',
        'tipe_kendaraan' => 'vehicle_type',
        'fuel_type' => 'fuel_type',
        'jenis_bbm' => 'fuel_type',
        'bahan_bakar' => 'fuel_type',
        'vehicle_model' => 'vehicle_model',
        'model' => 'vehicle_model',
        'tipe' => 'vehicle_model',
        'brand' => 'brand',
        'merek' => 'brand',
        'detail' => 'detail',
        'detail_kendaraan' => 'detail',
        'keterangan' => 'detail',
        'ownership_type' => 'ownership_type',
        'kepemilikan' => 'ownership_type',
        'jenis_kepemilikan' => 'ownership_type',
        'is_active' => 'is_active',
        'aktif' => 'is_active',
        'status' => 'is_active',
        'status_aktif' => 'is_active',
    ];

    /**
     * @return array<int, array<string, string>>
     */
    public static function read(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('File tidak dapat dibaca.');
        }

        return match ($extension) {
            'xlsx' => self::readXlsx($path),
            'csv', 'txt' => self::readCsv($path),
            default => throw new RuntimeException('Format file harus .xlsx atau .csv.'),
        };
    }

    /**
     * @return array<int, array<string, string>>
     */
    private static function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('File CSV tidak dapat dibuka.');
        }

        $firstLine = fgets($handle) ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $matrix = [];

        while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            if ($row === [null] || $row === []) {
                continue;
            }

            $row = array_map(static function (mixed $value): string {
                $value = (string) $value;

                return trim(str_replace("\xEF\xBB\xBF", '', $value));
            }, $row);

            if (implode('', $row) === '') {
                continue;
            }

            $matrix[] = $row;
        }

        fclose($handle);

        return self::rowsFromMatrix($matrix);
    }

    /**
     * @return array<int, array<string, string>>
     */
    private static function readXlsx(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel tidak dapat dibuka.');
        }

        try {
            $sharedStrings = self::sharedStrings($zip);
            $sheetXml = self::firstSheetXml($zip);

            if ($sheetXml === null) {
                throw new RuntimeException('Worksheet Excel tidak ditemukan.');
            }

            $dom = new DOMDocument;

            if (! @$dom->loadXML($sheetXml, LIBXML_NONET | LIBXML_NOBLANKS)) {
                throw new RuntimeException('Isi worksheet Excel tidak valid.');
            }

            $xpath = new DOMXPath($dom);
            $matrix = [];

            foreach ($xpath->query('//*[local-name()="sheetData"]/*[local-name()="row"]') ?: [] as $rowNode) {
                if (! $rowNode instanceof DOMElement) {
                    continue;
                }

                $values = [];

                foreach ($xpath->query('./*[local-name()="c"]', $rowNode) ?: [] as $cellNode) {
                    if (! $cellNode instanceof DOMElement) {
                        continue;
                    }

                    $column = self::columnIndex($cellNode->getAttribute('r'));
                    $values[$column] = self::cellValue($xpath, $cellNode, $sharedStrings);
                }

                if ($values === []) {
                    continue;
                }

                ksort($values);
                $lastColumn = max(array_keys($values));
                $matrix[] = array_map(
                    static fn (int $index): string => (string) ($values[$index] ?? ''),
                    range(0, $lastColumn),
                );
            }

            return self::rowsFromMatrix($matrix);
        } finally {
            $zip->close();
        }
    }

    /**
     * @return array<int, string>
     */
    private static function sharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');

        if ($xml === false) {
            return [];
        }

        $dom = new DOMDocument;

        if (! @$dom->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS)) {
            return [];
        }

        $xpath = new DOMXPath($dom);
        $strings = [];

        foreach ($xpath->query('//*[local-name()="si"]') ?: [] as $node) {
            $text = '';

            foreach ($xpath->query('.//*[local-name()="t"]', $node) ?: [] as $textNode) {
                $text .= $textNode->textContent;
            }

            $strings[] = $text;
        }

        return $strings;
    }

    private static function firstSheetXml(ZipArchive $zip): ?string
    {
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');

        if ($sheet !== false) {
            return $sheet;
        }

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);

            if (is_string($name) && preg_match('#^xl/worksheets/[^/]+\.xml$#', $name) === 1) {
                $contents = $zip->getFromName($name);

                return $contents === false ? null : $contents;
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>  $sharedStrings
     */
    private static function cellValue(DOMXPath $xpath, DOMElement $cell, array $sharedStrings): string
    {
        $type = $cell->getAttribute('t');

        if ($type === 'inlineStr') {
            $text = '';

            foreach ($xpath->query('.//*[local-name()="t"]', $cell) ?: [] as $node) {
                $text .= $node->textContent;
            }

            return trim($text);
        }

        $valueNode = $xpath->query('./*[local-name()="v"]', $cell)?->item(0);
        $value = $valueNode?->textContent ?? '';

        if ($type === 's') {
            return trim($sharedStrings[(int) $value] ?? '');
        }

        return trim($value);
    }

    private static function columnIndex(string $reference): int
    {
        preg_match('/^([A-Z]+)/i', $reference, $matches);
        $letters = strtoupper($matches[1] ?? 'A');
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return max(0, $index - 1);
    }

    /**
     * @param  array<int, array<int, string>>  $matrix
     * @return array<int, array<string, string>>
     */
    private static function rowsFromMatrix(array $matrix): array
    {
        if ($matrix === []) {
            return [];
        }

        $headers = array_map([self::class, 'canonicalHeader'], array_shift($matrix) ?? []);

        if (! in_array('license_plate', $headers, true) || ! in_array('owner', $headers, true)) {
            throw new RuntimeException('Header wajib tidak ditemukan. Gunakan kolom license_plate/nomor_kendaraan dan owner/pemilik.');
        }

        $rows = [];

        foreach ($matrix as $row) {
            $data = [];

            foreach ($headers as $index => $header) {
                if ($header === '') {
                    continue;
                }

                $data[$header] = trim((string) ($row[$index] ?? ''));
            }

            if (implode('', $data) !== '') {
                $rows[] = $data;
            }
        }

        return $rows;
    }

    private static function canonicalHeader(mixed $value): string
    {
        $header = strtolower(trim((string) $value));
        $header = preg_replace('/[^a-z0-9]+/', '_', $header) ?? '';
        $header = trim($header, '_');

        return self::HEADER_ALIASES[$header] ?? $header;
    }
}
