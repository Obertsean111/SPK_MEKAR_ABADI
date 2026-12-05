<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\StockImportService;
use Throwable;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $period)) {
            $period = now()->format('Y-m');
        }

        $periodMonth = Carbon::createFromFormat('Y-m', $period)->startOfMonth()->toDateString();

        $stocks = Stock::with('product')
            ->whereDate('period_month', $periodMonth)
            ->orderBy('product_id')
            ->paginate(30)
            ->withQueryString();

        return view('stocks.index', compact('stocks', 'period'));
    }

    public function template()
    {
        $filename = 'template_import_stok.csv';
        $headers = ['nama_produk', 'bulan', 'stok_awal', 'stok_akhir'];
        $example = ['Beras Premium', '2026-01', '100', '80'];

        return response()->streamDownload(function () use ($headers, $example) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            fputcsv($handle, $example);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request, StockImportService $importer)
    {
        $request->validate([
    'file' => [
        'required',
        'file',
        'max:10240',
        function ($attribute, $value, $fail) {
            $extension = strtolower(
                $value->getClientOriginalExtension()
            );

            if (!in_array($extension, ['csv', 'xlsx'])) {
                $fail('File harus berformat CSV atau XLSX.');
            }
        },
    ],
]);

        try {
            $result = $importer->import($request->file('file'));

            $message = "Import stok berhasil: {$result['imported']} data baru ditambahkan";

            if ($result['updated'] > 0) {
                $message .= ", {$result['updated']} data diperbarui";
            }

            return redirect()
                ->route('stocks.index', ['period' => $request->input('period', now()->format('Y-m'))])
                ->with('ok', $message . '.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $period = $request->query('period', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $period)) {
            $period = now()->format('Y-m');
        }

        return view('stocks.form', [
            'stock' => new Stock(['period_month' => Carbon::createFromFormat('Y-m', $period)->startOfMonth()]),
            'products' => Product::orderBy('code')->get(),
            'period' => $period,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'period_month' => ['required', 'date_format:Y-m'],
            'opening_stock' => ['required', 'numeric', 'min:0'],
            'closing_stock' => ['required', 'numeric', 'min:0'],
        ]);

        $data['period_month'] = Carbon::createFromFormat('Y-m', $data['period_month'])->startOfMonth()->toDateString();

        $duplicate = Stock::where('product_id', $data['product_id'])
            ->whereDate('period_month', $data['period_month'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'period_month' => 'Data stok untuk produk dan bulan tersebut sudah ada. Gunakan Edit untuk memperbaruinya.',
            ])->withInput();
        }

        Stock::create($data);

        return redirect()->route('stocks.index', ['period' => substr($data['period_month'], 0, 7)])
            ->with('ok', 'Data stok bulanan berhasil ditambahkan.');
    }

    public function edit(Stock $stock)
    {
        return view('stocks.form', [
            'stock' => $stock,
            'products' => Product::orderBy('code')->get(),
            'period' => $stock->period_month->format('Y-m'),
        ]);
    }

    public function update(Request $request, Stock $stock)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'period_month' => ['required', 'date_format:Y-m'],
            'opening_stock' => ['required', 'numeric', 'min:0'],
            'closing_stock' => ['required', 'numeric', 'min:0'],
        ]);

        $data['period_month'] = Carbon::createFromFormat('Y-m', $data['period_month'])->startOfMonth()->toDateString();

        $duplicate = Stock::where('product_id', $data['product_id'])
            ->whereDate('period_month', $data['period_month'])
            ->where('id', '!=', $stock->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'period_month' => 'Data stok untuk produk dan bulan tersebut sudah ada.',
            ])->withInput();
        }

        $stock->update($data);

        return redirect()->route('stocks.index', ['period' => substr($data['period_month'], 0, 7)])
            ->with('ok', 'Data stok bulanan berhasil diperbarui.');
    }

    public function destroy(Stock $stock)
    {
        $period = $stock->period_month->format('Y-m');
        $stock->delete();

        return back()->with('ok', 'Data stok berhasil dihapus.');
    }
}
