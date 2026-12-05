<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use ZipArchive;

class SaleImportService
{
    /**
     * Import CSV or XLSX with columns:
     * tanggal | kode_produk | jumlah
     * Header names are case-insensitive and may use spaces/underscores.
     */
    public function import(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, ['csv', 'xlsx'], true)) {
            throw new RuntimeException('Format file harus CSV atau XLSX.');
        }

        $rows = $extension === 'csv'
            ? $this->readCsv($file->getRealPath())
            : $this->readXlsx($file->getRealPath());

        if (count($rows) < 2) {
            throw new RuntimeException('File tidak memiliki data penjualan selain header.');
        }

        $products = Product::query()->get()->keyBy(fn ($p) => strtoupper(trim($p->code)));
        $errors = [];
        $prepared = [];

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

            $line = $index + 1;
            $dateValue = trim((string)($row['tanggal'] ?? ''));
            $code = strtoupper(trim((string)($row['kode_produk'] ?? '')));
            $quantityValue = trim((string)($row['jumlah'] ?? ''));

            if ($dateValue === '' && $code === '' && $quantityValue === '') {
                continue;
            }

            $date = $this->normalizeDate($dateValue);
            $quantity = $this->normalizeNumber($quantityValue);

            if (!$date) {
                $errors[] = "Baris {$line}: tanggal tidak valid.";
                continue;
            }
            if ($code === '') {
                $errors[] = "Baris {$line}: kode produk kosong.";
                continue;
            }
            if (!$products->has($code)) {
                $errors[] = "Baris {$line}: kode produk '{$code}' tidak ditemukan di Data Produk.";
                continue;
            }
            if ($quantity === null || $quantity <= 0) {
                $errors[] = "Baris {$line}: jumlah harus berupa angka lebih dari 0.";
                continue;
            }

            $prepared[] = [
                'product_id' => $products[$code]->id,
                'sale_date' => $date,
                'quantity' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($errors) {
            throw new RuntimeException(
                'Import dibatalkan karena ada kesalahan pada file. ' . implode(' ', array_slice($errors, 0, 8))
                . (count($errors) > 8 ? ' Dan masih ada kesalahan lainnya.' : '')
            );
        }

        if (!$prepared) {
            throw new RuntimeException('Tidak ada baris penjualan yang dapat diimport.');
        }

        DB::transaction(function () use ($prepared) {
            foreach (array_chunk($prepared, 500) as $chunk) {
                Sale::insert($chunk);
            }
        });

        return ['imported' => count($prepared)];
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if (!$handle) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            $rows[] = $data;
        }
        fclose($handle);

        return $this->rowsToAssociative($rows);
    }

    private function readXlsx(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Import XLSX membutuhkan ekstensi PHP ZIP. Aktifkan extension=zip di php.ini lalu restart PHP/Apache.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File XLSX tidak dapat dibuka.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = simplexml_load_string($sharedXml);
            if ($xml) {
                $namespaces = $xml->getNamespaces(true);
                $main = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
                $xml->registerXPathNamespace('x', $main);
                foreach ($xml->xpath('//x:si') as $si) {
                    $text = '';
                    foreach ($si->xpath('.//x:t') as $t) {
                        $text .= (string)$t;
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $sheetPath = 'xl/worksheets/sheet1.xml';
        $sheetXml = $zip->getFromName($sheetPath);
        if ($sheetXml === false) {
            $zip->close();
            throw new RuntimeException('Worksheet pertama pada XLSX tidak ditemukan.');
        }

        $xml = simplexml_load_string($sheetXml);
        if (!$xml) {
            $zip->close();
            throw new RuntimeException('Worksheet XLSX tidak dapat dibaca.');
        }

        $namespaces = $xml->getNamespaces(true);
        $main = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $xml->registerXPathNamespace('x', $main);
        $rows = [];

        foreach ($xml->xpath('//x:sheetData/x:row') as $row) {
            $values = [];
            foreach ($row->xpath('./x:c') as $cell) {
                $ref = (string)$cell['r'];
                $column = preg_replace('/\d+/', '', $ref);
                $index = $this->columnIndex($column);
                $type = (string)$cell['t'];
                $valueNode = $cell->xpath('./x:v');
                $value = $valueNode ? (string)$valueNode[0] : '';

                if ($type === 's') {
                    $value = $sharedStrings[(int)$value] ?? '';
                } elseif ($type === 'inlineStr') {
                    $texts = $cell->xpath('.//x:t');
                    $value = '';
                    foreach ($texts as $text) {
                        $value .= (string)$text;
                    }
                }

                $values[$index] = $value;
            }

            if ($values) {
                ksort($values);
                $rows[] = array_values($values);
            }
        }

        $zip->close();
        return $this->rowsToAssociative($rows);
    }

    private function rowsToAssociative(array $rows): array
    {
        if (!$rows) {
            return [];
        }

        $headers = array_map(fn ($h) => $this->normalizeHeader((string)$h), $rows[0]);
        $aliases = [
            'tanggal' => ['tanggal', 'date', 'sale_date', 'tgl'],
            'kode_produk' => ['kode_produk', 'kode produk', 'kode', 'product_code', 'code'],
            'jumlah' => ['jumlah', 'quantity', 'qty', 'jumlah terjual', 'jumlah_unit'],
        ];

        $mapped = [];
        foreach ($aliases as $target => $names) {
            foreach ($names as $name) {
                $key = $this->normalizeHeader($name);
                $position = array_search($key, $headers, true);
                if ($position !== false) {
                    $mapped[$target] = $position;
                    break;
                }
            }
        }

        foreach (array_keys($aliases) as $required) {
            if (!array_key_exists($required, $mapped)) {
                throw new RuntimeException("Kolom '{$required}' tidak ditemukan. Gunakan header: tanggal, kode_produk, jumlah.");
            }
        }

        $result = [$mapped ? $this->headerMarker() : []];
        foreach (array_slice($rows, 1) as $row) {
            $result[] = [
                'tanggal' => $row[$mapped['tanggal']] ?? '',
                'kode_produk' => $row[$mapped['kode_produk']] ?? '',
                'jumlah' => $row[$mapped['jumlah']] ?? '',
            ];
        }
        return $result;
    }

    private function headerMarker(): array
    {
        return ['tanggal' => 'tanggal', 'kode_produk' => 'kode_produk', 'jumlah' => 'jumlah'];
    }

    private function normalizeHeader(string $value): string
{
    // Hapus BOM UTF-8
    $value = preg_replace('/^\xEF\xBB\xBF/', '', $value);

    // Hapus karakter tersembunyi dan spasi di awal/akhir
    $value = trim($value);

    // Samakan huruf besar dan kecil
    $value = strtolower($value);

    // Normalisasi spasi
    $value = preg_replace('/\s+/', ' ', $value);

    // Samakan format pemisah nama kolom
    return str_replace(['-', '/'], '_', $value);
}

    private function columnIndex(string $column): int
    {
        $column = strtoupper($column);
        $index = 0;
        for ($i = 0; $i < strlen($column); $i++) {
            $index = $index * 26 + (ord($column[$i]) - 64);
        }
        return $index - 1;
    }

    private function normalizeDate(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        if (is_numeric($value) && (float)$value > 20000) {
            $timestamp = ((float)$value - 25569) * 86400;
            return gmdate('Y-m-d', (int)$timestamp);
        }

        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'm/d/Y', 'Y/m/d', 'd.m.Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        $timestamp = strtotime($value);
        return $timestamp ? date('Y-m-d', $timestamp) : null;
    }

    private function normalizeNumber(string $value): ?float
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        $value = preg_replace('/[^0-9,.-]/', '', $value);
        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } elseif (str_contains($value, ',')) {
            $value = str_replace(',', '.', $value);
        }
        return is_numeric($value) ? (float)$value : null;
    }
}
