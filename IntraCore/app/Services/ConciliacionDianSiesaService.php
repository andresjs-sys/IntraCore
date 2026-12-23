<?php

namespace App\Services;

use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use ZipArchive;

class ConciliacionDianSiesaService
{
    public static function readDianZip(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new InvalidArgumentException('No fue posible abrir el ZIP de la DIAN.');
        }

        $baseDirectory = storage_path('app/tmp');
        if (!is_dir($baseDirectory) && !mkdir($baseDirectory, 0775, true) && !is_dir($baseDirectory)) {
            throw new RuntimeException('No fue posible crear la carpeta temporal de DIAN.');
        }
        if (!is_writable($baseDirectory)) {
            throw new RuntimeException('La carpeta temporal de DIAN no tiene permisos de escritura.');
        }

        $tempDirectory = $baseDirectory . '/dian_' . bin2hex(random_bytes(8));
        if (!mkdir($tempDirectory, 0775, true) && !is_dir($tempDirectory)) {
            throw new RuntimeException('No fue posible crear la carpeta temporal del ZIP.');
        }
        $zip->extractTo($tempDirectory);
        $zip->close();

        $records = [];
        $invalidXml = 0;
        self::readDianDirectory($tempDirectory, $tempDirectory, $records, $invalidXml);
        self::removeDirectory($tempDirectory);

        $unique = [];
        foreach ($records as $record) {
            $cufe = strtoupper(trim((string) $record['cufe']));
            if ($cufe !== '') {
                $unique[$cufe] = $record;
            }
        }

        return [
            'records' => array_values($unique),
            'invalid_xml' => $invalidXml,
            'duplicates' => max(0, count($records) - count($unique)),
        ];
    }

    private static function readDianDirectory(string $directory, string $root, array &$records, int &$invalidXml): void
    {
        foreach (glob(rtrim($directory, '/') . '/*') ?: [] as $file) {
            if (is_dir($file)) {
                self::readDianDirectory($file, $root, $records, $invalidXml);
                continue;
            }

            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if ($extension === 'zip') {
                $nested = $root . '/nested_' . bin2hex(random_bytes(6));
                mkdir($nested, 0775, true);
                $nestedZip = new ZipArchive();
                if ($nestedZip->open($file) === true) {
                    $nestedZip->extractTo($nested);
                    $nestedZip->close();
                    self::readDianDirectory($nested, $root, $records, $invalidXml);
                }
                continue;
            }

            if ($extension !== 'xml') {
                continue;
            }

            $xml = file_get_contents($file);
            if ($xml === false) {
                $invalidXml++;
                continue;
            }

            $previous = libxml_use_internal_errors(true);
            $document = simplexml_load_string($xml);
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            if ($document === false) {
                $invalidXml++;
                continue;
            }

            $dom = dom_import_simplexml($document)?->ownerDocument;
            if (!$dom instanceof \DOMDocument) {
                $invalidXml++;
                continue;
            }

            $xpath = new \DOMXPath($dom);
            $cufe = self::firstText($xpath, "//*[local-name()='UUID']");
            if ($cufe === '') {
                $cufe = self::firstText($xpath, "//*[local-name()='ExtensionContent']//*[local-name()='UUID']");
            }
            if ($cufe === '') {
                $invalidXml++;
                continue;
            }

            $records[] = [
                'cufe' => $cufe,
                'numero_documento' => self::firstText($xpath, "/*[local-name()='Invoice']/*[local-name()='ID'][1]"),
                'fecha_emision' => self::normalizeDate(self::firstText($xpath, "/*[local-name()='Invoice']/*[local-name()='IssueDate'][1]")),
                'emisor' => self::firstText($xpath, "//*[local-name()='AccountingSupplierParty']//*[local-name()='RegistrationName']"),
                'nombre_archivo' => basename($file),
            ];
        }
    }

    private static function firstText(\DOMXPath $xpath, string $expression): string
    {
        $nodes = $xpath->query($expression);
        if ($nodes === false || $nodes->length === 0) {
            return '';
        }
        return trim((string) $nodes->item(0)?->textContent);
    }

    private static function normalizeDate(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        $timestamp = strtotime($value);
        return $timestamp ? date('Y-m-d', $timestamp) : '';
    }

    private static function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }
        foreach (scandir($directory) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $directory . '/' . $entry;
            is_dir($path) ? self::removeDirectory($path) : unlink($path);
        }
        rmdir($directory);
    }

    public static function readSiesaWorkbook(string $path): array
    {
        try {
            $spreadsheet = IOFactory::load($path);
        } catch (\Throwable $exception) {
            throw new InvalidArgumentException('No fue posible leer el archivo Excel de Siesa.');
        }

        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray(null, true, true, true);
        $headerRow = null;
        $headers = [];

        foreach ($rows as $rowNumber => $row) {
            $normalized = [];
            foreach ($row as $column => $value) {
                $normalized[$column] = self::normalizeHeader((string) $value);
            }
            if (in_array('cufe', $normalized, true)) {
                $headerRow = $rowNumber;
                $headers = $normalized;
                break;
            }
        }

        if ($headerRow === null) {
            throw new InvalidArgumentException('El archivo de Siesa no contiene una columna CUFE.');
        }

        $columnMap = [];
        foreach ($headers as $column => $header) {
            if ($header !== '') {
                $columnMap[$header] = $column;
            }
        }

        $records = [];
        $ignored = 0;
        foreach ($rows as $rowNumber => $row) {
            if ($rowNumber <= $headerRow) {
                continue;
            }

            $cufe = trim((string) ($row[$columnMap['cufe']] ?? ''));
            if ($cufe === '') {
                $ignored++;
                continue;
            }

            $records[] = [
                'cufe' => $cufe,
                'numero_factura' => trim((string) self::columnValue($row, $columnMap, ['numero_factura', 'factura', 'numero_documento'])),
                'estado_documento' => trim((string) self::columnValue($row, $columnMap, ['estado_documento', 'estado'])),
                'acuse_recibido' => self::booleanValue(self::columnValue($row, $columnMap, ['acuse_recibido', 'acuse'])),
                'recibo_bien_servicio' => self::booleanValue(self::columnValue($row, $columnMap, ['recibo_bien_servicio', 'recibo_bien_o_servicio', 'recibo'])),
                'aceptacion_expresa' => self::booleanValue(self::columnValue($row, $columnMap, ['aceptacion_expresa'])),
                'aceptacion_tacita' => self::booleanValue(self::columnValue($row, $columnMap, ['aceptacion_tacita'])),
                'reclamo' => self::booleanValue(self::columnValue($row, $columnMap, ['reclamo'])),
            ];
        }

        return ['records' => $records, 'ignored_rows' => $ignored];
    }

    private static function columnValue(array $row, array $columnMap, array $headers): mixed
    {
        $header = self::matchHeader($columnMap, $headers);
        $column = $columnMap[$header] ?? null;
        return $column === null ? null : ($row[$column] ?? null);
    }

    private static function normalizeHeader(string $header): string
    {
        $header = strtolower(trim($header));
        $header = strtr($header, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n']);
        $header = preg_replace('/[^a-z0-9]+/', '_', $header) ?: '';
        return trim($header, '_');
    }

    private static function matchHeader(array $columnMap, array $headers): string
    {
        foreach ($headers as $header) {
            if (isset($columnMap[$header])) {
                return $header;
            }
        }
        return '';
    }

    private static function booleanValue(mixed $value): bool
    {
        $value = strtolower(trim((string) $value));
        return in_array($value, ['1', 'si', 'sí', 'x', 'true', 'yes', 'recibido', 'aceptado'], true);
    }
}
