<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\RocSawService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, RocSawService $service)
    {
        $start = $request->query(
            'period_start',
            now()->startOfMonth()->format('Y-m-d')
        );

        $end = $request->query(
            'period_end',
            now()->endOfMonth()->format('Y-m-d')
        );

        // Pastikan format tanggal valid
        if (!strtotime($start)) {
            $start = now()->startOfMonth()->format('Y-m-d');
        }

        if (!strtotime($end)) {
            $end = now()->endOfMonth()->format('Y-m-d');
        }

        // Jika tanggal akhir lebih kecil dari tanggal mulai
        if ($end < $start) {
            $end = $start;
        }

        // Hitung ROC-SAW berdasarkan periode yang dipilih
        $result = $service->calculate($start, $end);

        return view('dashboard.index', [
            'products' => Product::count(),
            'sales' => Sale::whereBetween('sale_date', [$start, $end])->count(),
            'active' => count($result['rows']),
            'top' => array_slice($result['rows'], 0, 3),
            'start' => $start,
            'end' => $end,
        ]);
    }
}