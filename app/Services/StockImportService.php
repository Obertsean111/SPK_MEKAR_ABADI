<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use ZipArchive;

class StockImportService
{
    /**
     * Import CSV/XLSX dengan kolom:
     * kode_produk | bulan | stok_awal | stok_akhir
     *
     * Kode produk harus sudah ada di Data Produk.
     * Jika produk + bulan sudah ada, data akan diperbarui.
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
            throw new RuntimeException('File tidak memiliki data stok selain header.');
        }

        // Import stok menggunakan NAMA PRODUK sebagai identitas utama.
        // Ini mengikuti tampilan Data Produk sehingga pengguna tidak perlu
        // menambahkan kolom kode produk ke file stok.
        $products = Product::query()->get();
        $productsByName = $products->groupBy(fn ($product) => strtolower(trim($product->name)));

        $errors = [];
        $prepared = [];
        $seen = [];

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

            $line = $index + 1;
            $productName = trim((string) ($row['nama_produk'] ?? ''));
            $periodValue = trim((string) ($row['bulan'] ?? ''));
            $openingValue = trim((string) ($row['stok_awal'] ?? ''));
            $closingValue = trim((string) ($row['stok_akhir'] ?? ''));

            if ($productName === '' && $periodValue === '' && $openingValue === '' && $closingValue === '') {
                continue;
            }

            if ($productName === '') {
                $errors[] = "Baris {$line}: nama produk kosong.";
                continue;
            }

            $matches = $productsByName->get(strtolower($productName), collect());
            if ($matches->count() === 0) {
                $errors[] = "Baris {$line}: produk '{$productName}' tidak ditemukan di Data Produk.";
                continue;
            }

            if ($matches->count() > 1) {
                $errors[] = "Baris {$line}: nama produk '{$productName}' tidak unik di Data Produk. Gunakan nama produk yang unik.";
                continue;
            }

            $period = $this->normalizeMonth($periodValue);
            if (!$period) {
                $errors[] = "Baris {$line}: bulan '{$periodValue}' tidak valid. Gunakan format YYYY-MM, misalnya 2026-01.";
                continue;
            }

            $opening = $this->normalizeNumber($openingValue);
            $closing = $this->normalizeNumber($closingValue);

            if ($opening === null || $opening < 0) {
                $errors[] = "Baris {$line}: stok awal harus berupa angka 0 atau lebih.";
                continue;
            }

            if ($closing === null || $closing < 0) {
                $errors[] = "Baris {$line}: stok akhir harus berupa angka 0 atau lebih.";
                continue;
            }

            $productId = $matches->first()->id;
            $key = $productId . '|' . $period;

            if (isset($seen[$key])) {
                $errors[] = "Baris {$line}: produk '{$code}' dan bulan '{$period}' muncul lebih dari satu kali dalam file.";
                continue;
            }

            $seen[$key] = true;

            $prepared[] = [
                'product_id' => $productId,
                'period_month' => $period,
                'opening_stock' => $opening,
                'closing_stock' => $closing,
            ];
        }

        if ($errors) {
            throw new RuntimeException(
                'Import dibatalkan karena ada kesalahan pada file. '
                . implode(' ', array_slice($errors, 0, 8))
                . (count($errors) > 8 ? ' Dan masih ada kesalahan lainnya.' : '')
            );
        }

        if (!$prepared) {
            throw new RuntimeException('Tidak ada baris stok yang dapat diimport.');
        }

        $imported = 0;
        $updated = 0;

        DB::transaction(function () use ($prepared, &$imported, &$updated) {
            foreach ($prepared as $row) {
                $stock = Stock::where('product_id', $row['product_id'])
                    ->whereDate('period_month', $row['period_month'])
                    ->first();

                if ($stock) {
                    $stock->update([
                        'opening_stock' => $row['opening_stock'],
                        'closing_stock' => $row['closing_stock'],
                    ]);
                    $updated++;
                } else {
                    Stock::create($row);
                    $imported++;
                }
            }
        });

        return [
            'imported' => $imported,
            'updated' => $updated,
        ];
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if (!$handle) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        // Baca satu baris untuk menentukan delimiter, lalu rewind agar
        // tidak ada baris yang terlewat.
        $sample = fgets($handle);
        if ($sample === false) {
            fclose($handle);
            return [];
        }

        $delimiter = substr_count($sample, ';') > substr_count($sample, ',')
            ? ';'
            : ',';

        rewind($handle);

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = $data;
        }

        fclose($handle);

        return $this->rowsToAssociative($rows);
    }

    private function readXlsx(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException(
                'Import XLSX membutuhkan ekstensi PHP ZIP. Aktifkan extension=zip di php.ini lalu restart PHP/Apache.'
            );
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
                        $text .= (string) $t;
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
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
                $ref = (string) $cell['r'];
                $column = preg_replace('/\d+/', '', $ref);
                $index = $this->columnIndex($column);
                $type = (string) $cell['t'];
                $valueNode = $cell->xpath('./x:v');
                $value = $valueNode ? (string) $valueNode[0] : '';

                if ($type === 's') {
                    $value = $sharedStrings[(int) $value] ?? '';
                } elseif ($type === 'inlineStr') {
                    $texts = $cell->xpath('.//x:t');
                    $value = '';
                    foreach ($texts as $text) {
                        $value .= (string) $text;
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

        $headers = array_map(
            fn ($header) => $this->normalizeHeader((string) $header),
            $rows[0]
        );

        $aliases = [
            'nama_produk' => ['nama_produk', 'nama produk', 'produk', 'product_name', 'product name', 'name'],
            'bulan' => ['bulan', 'periode', 'periode_bulan', 'periode bulan', 'period_month', 'month'],
            'stok_awal' => ['stok_awal', 'stok awal', 'opening_stock', 'opening stock'],
            'stok_akhir' => ['stok_akhir', 'stok akhir', 'closing_stock', 'closing stock'],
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
                throw new RuntimeException(
                    "Kolom '{$required}' tidak ditemukan. Gunakan header: nama_produk, bulan, stok_awal, stok_akhir."
                );
            }
        }

        $result = [$this->headerMarker()];

        foreach (array_slice($rows, 1) as $row) {
            $result[] = [
                'nama_produk' => $row[$mapped['nama_produk']] ?? '',
                'bulan' => $row[$mapped['bulan']] ?? '',
                'stok_awal' => $row[$mapped['stok_awal']] ?? '',
                'stok_akhir' => $row[$mapped['stok_akhir']] ?? '',
            ];
        }

        return $result;
    }

    private function headerMarker(): array
    {
        return [
            'nama_produk' => 'nama_produk',
            'bulan' => 'bulan',
            'stok_awal' => 'stok_awal',
            'stok_akhir' => 'stok_akhir',
        ];
    }

    private function normalizeHeader(string $value): string
    {
        // Hapus BOM UTF-8 yang sering ikut pada CSV hasil Excel.
        $value = preg_replace('/^\xEF\xBB\xBF/', '', $value);
        $value = strtolower(trim($value));
        $value = preg_replace('/\s+/', ' ', $value);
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

    private function normalizeMonth(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        // Excel serial date.
        if (is_numeric($value) && (float) $value > 20000) {
            try {
                $timestamp = ((float) $value - 25569) * 86400;
                return Carbon::createFromTimestampUTC((int) $timestamp)
                    ->startOfMonth()
                    ->toDateString();
            } catch (\Throwable $e) {
                return null;
            }
        }

        if (preg_match('/^\d{4}-\d{2}$/', $value)) {
            try {
                return Carbon::createFromFormat('Y-m', $value)
                    ->startOfMonth()
                    ->toDateString();
            } catch (\Throwable $e) {
                return null;
            }
        }

        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'Y/m/d', 'm/d/Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-01');
            }
        }

        try {
            return Carbon::parse($value)->startOfMonth()->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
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

        return is_numeric($value) ? (float) $value : null;
    }
}
