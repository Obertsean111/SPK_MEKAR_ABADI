<?php

namespace App\Services;

use App\Models\Criteria;
use App\Models\Product;
use App\Models\Stock;
use Carbon\Carbon;

class RocSawService
{
    public function calculate(string $start, string $end): array
    {
        /*
        |--------------------------------------------------------------------------
        | 1. PERHITUNGAN BOBOT ROC
        |--------------------------------------------------------------------------
        */

        $criteria = Criteria::orderBy('rank')->get();
        $m = $criteria->count();

        foreach ($criteria as $criterion) {
            $sum = 0;

            for ($j = $criterion->rank; $j <= $m; $j++) {
                $sum += 1 / $j;
            }

            $criterion->calc_weight = $m > 0
                ? $sum / $m
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | 2. MENENTUKAN PERIODE PENELITIAN
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::parse($start)->startOfMonth();
        $endDate = Carbon::parse($end)->startOfMonth();

        $startMonth = $startDate->format('Y-m-d');
        $endMonth = $endDate->format('Y-m-d');

        $expectedMonths = $startDate->diffInMonths($endDate) + 1;

        /*
        |--------------------------------------------------------------------------
        | 3. MENGAMBIL DATA PRODUK DAN PENJUALAN
        |--------------------------------------------------------------------------
        */

        $products = Product::with([
            'sales' => function ($query) use ($start, $end) {
                $query->whereBetween('sale_date', [$start, $end]);
            },
        ])
        ->orderBy('code')
        ->get();

        $rows = [];
        $missingStocks = [];

        /*
        |--------------------------------------------------------------------------
        | 4. MEMBENTUK MATRIKS KEPUTUSAN
        |--------------------------------------------------------------------------
        */

        foreach ($products as $product) {

            // C1: Jumlah penjualan
            $sales = (float) $product->sales->sum('quantity');

            // C2: Frekuensi transaksi
            $frequency = $product->sales->count();

            // Hanya produk dengan aktivitas penjualan
            if ($sales <= 0) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | 5. MENGAMBIL DATA STOK BULANAN
            |--------------------------------------------------------------------------
            */

            $monthlyStocks = Stock::where('product_id', $product->id)
                ->whereBetween('period_month', [
                    $startMonth,
                    $endMonth
                ])
                ->orderBy('period_month')
                ->get();

            // Memastikan data stok tersedia untuk seluruh bulan
            if ($monthlyStocks->count() != $expectedMonths) {

                $missingStocks[] = [
                    'code' => $product->code,
                    'name' => $product->name,
                    'expected_months' => $expectedMonths,
                    'available_months' => $monthlyStocks->count(),
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | 6. MENGHITUNG RATA-RATA STOK
            |--------------------------------------------------------------------------
            */

            $totalMonthlyAverage = 0;

            foreach ($monthlyStocks as $stock) {

                // Rata-rata stok setiap bulan
                $monthlyAverage = (
                    (float) $stock->opening_stock +
                    (float) $stock->closing_stock
                ) / 2;

                $totalMonthlyAverage += $monthlyAverage;
            }

            // Rata-rata stok selama periode penelitian
            $averageStock = $totalMonthlyAverage / $expectedMonths;

            if ($averageStock <= 0) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | 7. MENGHITUNG KRITERIA C3 DAN C4
            |--------------------------------------------------------------------------
            */

            // C3: Perputaran stok
            $turnover = $sales / $averageStock;

            // C4: Harga produk
            $price = (float) $product->price;

            // Stok awal bulan pertama
            $opening = $monthlyStocks->first();

            // Stok akhir bulan terakhir
            $closing = $monthlyStocks->last();

            /*
            |--------------------------------------------------------------------------
            | 8. MENYIMPAN ALTERNATIF
            |--------------------------------------------------------------------------
            */

            $rows[] = [
                'product' => $product,

                'C1' => $sales,
                'C2' => $frequency,
                'C3' => $turnover,
                'C4' => $price,

                'opening_stock' => (float) $opening->opening_stock,
                'closing_stock' => (float) $closing->closing_stock,

                'average_stock' => $averageStock,

                'opening_stock_date' => $opening->period_month?->format('Y-m'),
                'closing_stock_date' => $closing->period_month?->format('Y-m'),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 9. MENENTUKAN NILAI MAKSIMUM DAN MINIMUM
        |--------------------------------------------------------------------------
        */

        $codes = ['C1', 'C2', 'C3', 'C4'];

        $max = [];
        $min = [];

        foreach ($codes as $code) {

            $values = collect($rows)->pluck($code);

            $max[$code] = $values->max() ?? 0;
            $min[$code] = $values->min() ?? 0;
        }

        /*
        |--------------------------------------------------------------------------
        | 10. NORMALISASI MATRIKS SAW
        |--------------------------------------------------------------------------
        */

        foreach ($rows as &$row) {

            foreach ($codes as $code) {

                $criterion = $criteria->firstWhere('code', $code);

                if (!$criterion) {
                    $row['N_' . $code] = 0;
                    continue;
                }

                // Normalisasi benefit dan cost
                $row['N_' . $code] = $criterion->type === 'benefit'
                    ? (
                        $max[$code] > 0
                            ? $row[$code] / $max[$code]
                            : 0
                    )
                    : (
                        $row[$code] > 0
                            ? $min[$code] / $row[$code]
                            : 0
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | 11. MENGHITUNG NILAI PREFERENSI SAW
            |--------------------------------------------------------------------------
            */

            $row['score'] = $criteria->sum(
                function ($criterion) use ($row) {
                    return (
                        ($row['N_' . $criterion->code] ?? 0)
                        * $criterion->calc_weight
                    );
                }
            );
        }

        unset($row);

        /*
        |--------------------------------------------------------------------------
        | 12. PEMERINGKATAN ALTERNATIF
        |--------------------------------------------------------------------------
        */

        usort($rows, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        foreach ($rows as $index => &$row) {
            $row['rank'] = $index + 1;
        }

        unset($row);

        /*
        |--------------------------------------------------------------------------
        | 13. MENGEMBALIKAN HASIL PERHITUNGAN
        |--------------------------------------------------------------------------
        */

        return compact(
            'criteria',
            'rows',
            'max',
            'min',
            'start',
            'end',
            'missingStocks'
        );
    }
}
