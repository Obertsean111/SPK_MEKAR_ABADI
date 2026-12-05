<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Services\SaleImportService;
use Illuminate\Http\Request;
use Throwable;

class SaleController extends Controller
{
    public function index()
    {
        return view('sales.index', [
            'sales' => Sale::with('product')->latest('sale_date')->latest('id')->paginate(100),
        ]);
    }

    public function create()
    {
        return view('sales.form', ['sale' => new Sale(), 'products' => Product::orderBy('code')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','exists:products,id'],
            'sale_date' => ['required','date'],
            'quantity' => ['required','numeric','min:0.01'],
        ]);
        Sale::create($data);
        return redirect()->route('sales.index')->with('ok', 'Penjualan berhasil ditambahkan.');
    }

    public function edit(Sale $sale)
    {
        return view('sales.form', ['sale' => $sale, 'products' => Product::orderBy('code')->get()]);
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'product_id' => ['required','exists:products,id'],
            'sale_date' => ['required','date'],
            'quantity' => ['required','numeric','min:0.01'],
        ]);
        $sale->update($data);
        return redirect()->route('sales.index')->with('ok', 'Penjualan berhasil diperbarui.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return back()->with('ok', 'Penjualan berhasil dihapus.');
    }

    public function import(Request $request, SaleImportService $importer)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:10240'],
        ]);

        try {
            $result = $importer->import($request->file('file'));
            return redirect()->route('sales.index')->with('ok', "Import berhasil: {$result['imported']} data penjualan ditambahkan.");
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

public function destroyAll()
{
    $deleted = Sale::query()->delete();

    if ($deleted == 0) {
        return back()->with('warning', 'Tidak ada data penjualan yang dapat dihapus.');
    }

    return back()->with(
        'ok',
        "{$deleted} data penjualan berhasil dihapus."
    );
}

    public function bulkDestroy(Request $request)
    {
        $ids = collect($request->input('selected_sales', []))
            ->filter(fn ($id) => ctype_digit((string)$id))
            ->map(fn ($id) => (int)$id)
            ->values()
            ->all();

        if (!$ids) {
            return back()->with('error', 'Pilih minimal satu data penjualan untuk dihapus.');
        }

        $deleted = Sale::whereIn('id', $ids)->delete();
        return back()->with('ok', "{$deleted} data penjualan berhasil dihapus.");
    }
}
