@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h3 class="mb-1">Data Stok Bulanan</h3>
        <p class="text-muted mb-0">Stok dicatat satu kali untuk setiap produk pada setiap periode bulan.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-success" href="{{ route('stocks.template') }}">Download Template</a>
        <a class="btn btn-dark" href="{{ route('stocks.create', ['period' => $period]) }}">+ Tambah Stok Bulanan</a>
    </div>
</div>

<div class="card p-3 mb-3">
    <form method="get" action="{{ route('stocks.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Pilih Periode Bulan</label>
            <input type="month" name="period" value="{{ $period }}" class="form-control" required>
        </div>
        <div class="col-md-auto">
            <button class="btn btn-primary">Tampilkan</button>
        </div>
    </form>
</div>

<div class="card p-3 mb-3">
    <h5 class="mb-3">Import Data Stok</h5>
    <form method="post" action="{{ route('stocks.import') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
        @csrf
        <input type="hidden" name="period" value="{{ $period }}">
        <div class="col-md-8">
            <label class="form-label fw-semibold">File Excel / CSV</label>
            <input type="file" name="file" class="form-control" accept=".xlsx,.csv,.txt" required>
            <div class="form-text">
                Format kolom: <strong>nama_produk, bulan, stok_awal, stok_akhir</strong>.
                Jika produk dan bulan sudah ada, data akan diperbarui.
            </div>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-success">Import Data Stok</button>
            <a href="{{ route('stocks.template') }}" class="btn btn-outline-secondary">Template CSV</a>
        </div>
    </form>
</div>

<div class="alert alert-info">
    <strong>Periode {{ \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y') }}:</strong>
    masukkan stok awal dan stok akhir setiap produk. Rata-rata stok dihitung otomatis dengan rumus
    <strong>(Stok Awal + Stok Akhir) / 2</strong>.
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Produk</th>
                    <th>Stok Awal</th>
                    <th>Stok Akhir</th>
                    <th>Rata-rata Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($stocks as $s)
                <tr>
                    <td>{{ $s->product->code }}</td>
                    <td>{{ $s->product->name }}</td>
                    <td>{{ number_format($s->opening_stock, 2, ',', '.') }}</td>
                    <td>{{ number_format($s->closing_stock, 2, ',', '.') }}</td>
                    <td>{{ number_format($s->average_stock, 2, ',', '.') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('stocks.edit', $s) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form class="d-inline" method="post" action="{{ route('stocks.destroy', $s) }}">
                            @csrf @method('delete')
                            <button onclick="return confirm('Hapus data stok bulan ini?')" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data stok untuk periode {{ \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y') }}.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $stocks->links() }}
</div>
@endsection
