<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jika tabel stocks masih memakai struktur lama (stock_date + quantity),
        // konversikan ke struktur bulanan (period_month + opening/closing_stock).
        if (!Schema::hasTable('stocks')) {
            return;
        }

        if (!Schema::hasColumn('stocks', 'stock_date')) {
            // Struktur bulanan sudah tersedia.
            return;
        }

        $legacyRows = DB::table('stocks')
            ->select('id', 'product_id', 'stock_date', 'quantity')
            ->orderBy('product_id')
            ->orderBy('stock_date')
            ->orderBy('id')
            ->get();

        // Lepaskan tabel lama setelah datanya dibaca, lalu buat ulang dengan
        // struktur bulanan. Data lama diringkas per produk + bulan:
        // record pertama = stok awal, record terakhir = stok akhir.
        Schema::disableForeignKeyConstraints();
        Schema::drop('stocks');
        Schema::enableForeignKeyConstraints();

        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->date('period_month');
            $table->decimal('opening_stock', 15, 4);
            $table->decimal('closing_stock', 15, 4);
            $table->timestamps();
            $table->unique(['product_id', 'period_month']);
            $table->index(['period_month', 'product_id']);
        });

        $grouped = [];
        foreach ($legacyRows as $row) {
            $month = date('Y-m-01', strtotime($row->stock_date));
            $key = $row->product_id . '|' . $month;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'product_id' => $row->product_id,
                    'period_month' => $month,
                    'opening_stock' => (float) $row->quantity,
                    'closing_stock' => (float) $row->quantity,
                ];
            } else {
                $grouped[$key]['closing_stock'] = (float) $row->quantity;
            }
        }

        foreach ($grouped as $row) {
            DB::table('stocks')->insert([
                ...$row,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Struktur lama tidak dipulihkan otomatis karena data bulanan telah
        // diringkas dari catatan stok sebelumnya.
    }
};
