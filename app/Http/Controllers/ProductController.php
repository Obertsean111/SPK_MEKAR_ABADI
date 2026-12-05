<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', ['products' => Product::orderBy('code')->paginate(15)]);
    }

    public function create()
    {
        return view('products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','max:50','unique:products,code'],
            'name' => ['required','max:255'],
            'price' => ['required','numeric','min:0'],
        ]);
        Product::create($data);
        return redirect()->route('products.index')->with('ok', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'code' => ['required','max:50','unique:products,code,'.$product->id],
            'name' => ['required','max:255'],
            'price' => ['required','numeric','min:0'],
        ]);
        $product->update($data);
        return redirect()->route('products.index')->with('ok', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok', 'Produk berhasil dihapus.');
    }
}
