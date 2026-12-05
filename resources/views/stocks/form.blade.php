@extends('layouts.app')
@section('content')
<h3>{{ $stock->exists ? 'Edit' : 'Tambah' }} Data Stok Bulanan</h3>
<div class="card p-4">
    <form method="post" action="{{ $stock->exists ? route('stocks.update', $stock) : route('stocks.store') }}">
        @csrf
        @if($stock->exists) @method('put') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Produk</label>
                <select name="product_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" @selected(old('product_id', $stock->product_id) == $p->id)>
                            {{ $p->code }} - {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Periode Bulan</label>
                <input name="period_month" type="month" class="form-control"
                       value="{{ old('period_month', optional($stock->period_month)->format('Y-m')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Stok Awal</label>
                <input name="opening_stock" type="number" min="0" step="0.0001" class="form-control"
                       value="{{ old('opening_stock', $stock->opening_stock) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Stok Akhir</label>
                <input name="closing_stock" type="number" min="0" step="0.0001" class="form-control"
                       value="{{ old('closing_stock', $stock->closing_stock) }}" required>
            </div>
        </div>

        <div class="alert alert-light border mt-3 mb-0">
            <strong>Rata-rata stok</strong> = (Stok Awal + Stok Akhir) / 2.
            Data ini digunakan untuk menghitung kriteria <strong>C3 Perputaran Stok</strong>.
        </div>

        <button class="btn btn-dark mt-4">Simpan</button>
        <a href="{{ route('stocks.index', ['period' => $period]) }}" class="btn btn-light mt-4">Kembali</a>
    </form>
</div>
@endsection
