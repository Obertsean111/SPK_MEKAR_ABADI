<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Services\RocSawService;
use Illuminate\Http\Request;

class CalculationController extends Controller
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

        if ($end < $start) {
            $end = $start;
        }

        return view('calculations.index', [
            'result' => $service->calculate($start, $end),
        ]);
    }

    public function run(Request $request, RocSawService $service)
    {
        $data = $request->validate([
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
        ]);

        $result = $service->calculate(
            $data['period_start'],
            $data['period_end']
        );

        /*
        |--------------------------------------------------------------------------
        | Jika tidak ada produk yang dapat dihitung
        |--------------------------------------------------------------------------
        */
        if (count($result['rows']) === 0) {

            $message = 'Tidak ada produk yang dapat dihitung pada periode tersebut.';

            if (count($result['missingStocks']) > 0) {

                $codes = collect($result['missingStocks'])
                    ->pluck('code')
                    ->implode(', ');

                $message .=
                    ' Stok awal/akhir belum lengkap untuk: ' .
                    $codes .
                    '. Tambahkan snapshot stok pada menu Data Stok.';

            } else {

                $message .=
                    ' Pastikan data penjualan tersedia dan stok periode sudah diisi.';
            }

            /*
            | Jika request berasal dari AJAX
            */
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'missingStocks' => $result['missingStocks'],
                ], 422);
            }

            return back()
                ->withErrors(['period_end' => $message])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan hasil perhitungan ke riwayat
        |--------------------------------------------------------------------------
        */
        $calculation = Calculation::create([
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],

            'criteria_snapshot' => collect($result['criteria'])
                ->map(fn ($c) => [
                    'code' => $c->code,
                    'name' => $c->name,
                    'type' => $c->type,
                    'rank' => $c->rank,
                    'weight' => $c->calc_weight,
                ])
                ->values()
                ->all(),

            'results_snapshot' => collect($result['rows'])
                ->map(fn ($r) => [
                    'code' => $r['product']->code,
                    'name' => $r['product']->name,

                    'C1' => $r['C1'],
                    'C2' => $r['C2'],
                    'C3' => $r['C3'],
                    'C4' => $r['C4'],

                    'opening_stock' => $r['opening_stock'],
                    'closing_stock' => $r['closing_stock'],
                    'average_stock' => $r['average_stock'],

                    'opening_stock_date' => $r['opening_stock_date'],
                    'closing_stock_date' => $r['closing_stock_date'],

                    'N_C1' => $r['N_C1'],
                    'N_C2' => $r['N_C2'],
                    'N_C3' => $r['N_C3'],
                    'N_C4' => $r['N_C4'],

                    'score' => $r['score'],
                    'rank' => $r['rank'],
                ])
                ->values()
                ->all(),

            'created_at' => now('Asia/Jakarta'),
            'updated_at' => now('Asia/Jakarta'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        |
        | Tidak redirect ke halaman results.
        | Data dikembalikan ke halaman perhitungan.
        |
        */
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Perhitungan ROC-SAW berhasil dihitung dan disimpan ke riwayat.',

                'calculation_id' => $calculation->id,

                'start' => $result['start'],
                'end' => $result['end'],

                'criteria' => collect($result['criteria'])
                    ->map(fn ($c) => [
                        'code' => $c->code,
                        'name' => $c->name,
                        'type' => $c->type,
                        'rank' => $c->rank,
                        'weight' => $c->calc_weight,
                    ])
                    ->values()
                    ->all(),

                'rows' => collect($result['rows'])
                    ->map(fn ($r) => [
                        'code' => $r['product']->code,
                        'name' => $r['product']->name,

                        'C1' => $r['C1'],
                        'C2' => $r['C2'],
                        'C3' => $r['C3'],
                        'C4' => $r['C4'],

                        'opening_stock' => $r['opening_stock'],
                        'closing_stock' => $r['closing_stock'],
                        'average_stock' => $r['average_stock'],

                        'N_C1' => $r['N_C1'],
                        'N_C2' => $r['N_C2'],
                        'N_C3' => $r['N_C3'],
                        'N_C4' => $r['N_C4'],

                        'score' => $r['score'],
                        'rank' => $r['rank'],
                    ])
                    ->values()
                    ->all(),

                'missingStocks' => $result['missingStocks'],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Fallback jika bukan AJAX
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('results.show', $calculation)
            ->with(
                'ok',
                'Perhitungan ROC-SAW berhasil dihitung dan disimpan ke riwayat.'
            );
    }

    public function results()
    {
        $calculation = Calculation::latest('created_at')->latest('id')->first();

        return $calculation
            ? redirect()->route('results.show', $calculation)
            : view('results.index', ['calculation' => null]);
    }

    public function show(Calculation $calculation)
    {
        return view('results.index', compact('calculation'));
    }

    public function history()
    {
        $calculations = Calculation::latest('created_at')
            ->latest('id')
            ->paginate(10);

        return view('calculations.history', compact('calculations'));
    }
}