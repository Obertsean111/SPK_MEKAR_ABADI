<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Criteria;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Stock;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ppic@example.com'],
            ['name' => 'PPIC CV Mekar Abadi', 'password' => Hash::make('password')]
        );

        $criteria = [
            ['C1','Jumlah Penjualan','benefit',1,0.5208333333],
            ['C2','Frekuensi Transaksi','benefit',2,0.2708333333],
            ['C3','Perputaran Stok','benefit',3,0.1458333333],
            ['C4','Harga Produk','cost',4,0.0625],
        ];

        foreach ($criteria as $c) {
            Criteria::updateOrCreate(
                ['code' => $c[0]],
                ['name' => $c[1], 'type' => $c[2], 'rank' => $c[3], 'weight' => $c[4]]
            );
        }

        $products = [
            ['A1','Minyak Goreng PP 1 LTR X 24',408634.60],
            ['A2','Tepung Terigu 1 KG X 10',94868.35],
            ['A3','Minyak Goreng PP 500 ML X 24',206728.56],
            ['A4','Beras Premium @5 KG',73667.96],
            ['A5','Santan Kelapa Cube 65 ML X 36 PCS',129958.21],
            ['A6','Minyak Goreng PP 800 ML X 24',332958.00],
            ['A7','Beras Premium @10 KG',147800.00],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['code' => $p[0]],
                ['name' => $p[1], 'price' => $p[2]]
            );
        }

        // Data penjualan uji untuk Januari-April 2026.
        $values = [
            ['A1',328119,6782], ['A2',150839,2176], ['A3',84715,2805],
            ['A4',58882,1999], ['A5',30433,1126], ['A6',20297,800], ['A7',17914,907],
        ];

        foreach ($values as [$code, $qty, $freq]) {
            $product = Product::where('code', $code)->first();
            Sale::where('product_id', $product->id)->delete();
            $base = intdiv($qty, $freq);
            $rem = $qty % $freq;
            for ($i = 0; $i < $freq; $i++) {
                Sale::create([
                    'product_id' => $product->id,
                    'sale_date' => date('Y-m-d', strtotime('2026-01-01 +'.($i % 120).' days')),
                    'quantity' => $base + ($i < $rem ? 1 : 0),
                ]);
            }
        }

        // Data stok uji dibuat per bulan. Untuk penelitian final, ganti dengan stok aktual.
        $stockValues = [
            ['A1',100,90,80,70,52], ['A2',80,76,72,68,65], ['A3',70,65,60,55,48],
            ['A4',60,56,52,49,45], ['A5',55,52,49,46,40], ['A6',45,42,39,36,30],
            ['A7',40,38,36,34,32],
        ];

        foreach ($stockValues as [$code, $janOpen, $janClose, $febClose, $marClose, $aprClose]) {
            $product = Product::where('code', $code)->first();
            Stock::where('product_id', $product->id)->delete();
            Stock::create(['product_id' => $product->id, 'period_month' => '2026-01-01', 'opening_stock' => $janOpen, 'closing_stock' => $janClose]);
            Stock::create(['product_id' => $product->id, 'period_month' => '2026-02-01', 'opening_stock' => $janClose, 'closing_stock' => $febClose]);
            Stock::create(['product_id' => $product->id, 'period_month' => '2026-03-01', 'opening_stock' => $febClose, 'closing_stock' => $marClose]);
            Stock::create(['product_id' => $product->id, 'period_month' => '2026-04-01', 'opening_stock' => $marClose, 'closing_stock' => $aprClose]);
        }
    }
}
