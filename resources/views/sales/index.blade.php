@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-start gap-3 mb-3" >
    <div>
        <h3 class="mb-1">Data Penjualan</h3>
        <p class="text-muted mb-0">Gunakan import Excel/CSV untuk memasukkan banyak transaksi sekaligus. Tanggal digunakan saat memilih periode ROC-SAW.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-dark" href="{{route('sales.create')}}">+ Tambah Manual</a>
    </div>
</div>

<div class="card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h5 class="mb-1">Import Penjualan</h5>
            <div class="text-muted small">Format <strong>.xlsx</strong> atau <strong>.csv</strong>, maksimal 10 MB.</div>
        </div>
    </div>
    <form method="post" action="{{route('sales.import')}}" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-7">
            <label class="form-label">File Excel/CSV</label>
            <input type="file" name="file" class="form-control" accept=".xlsx,.csv,.txt" required>
        </div>
        <div class="col-md-5">
            <button class="btn btn-success">Import Data Penjualan</button>
        </div>
    </form>
    <div class="alert alert-light border mt-3 mb-0 small">
        <strong>Format kolom:</strong> <code>tanggal</code>, <code>kode_produk</code>, <code>jumlah</code>.<br>
        Contoh: <code>2026-05-01 | A1 | 500</code>. Kode produk harus sudah tersedia pada menu <strong>Data Produk</strong>.
        Untuk file XLSX, data dibaca dari worksheet pertama.
    </div>
</div>


<form method="post" action="{{route('sales.bulkDestroy')}}" id="bulkDeleteForm">
    @csrf @method('delete')
    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <h5 class="mb-0">Daftar Penjualan</h5>
                <small class="text-muted">Centang beberapa data lalu hapus sekaligus.</small>
            </div>
           <div class="d-flex gap-2">
    <button type="submit"
            class="btn btn-outline-danger btn-sm"
            onclick="return confirmBulkDelete()">
        Hapus yang Dipilih
    </button>

    <button type="button"
            class="btn btn-danger btn-sm"
            onclick="confirmDeleteAllSales()">
        Hapus Semua Data
    </button>
</div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr>
                    <th style="width:40px"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                    <th>Tanggal</th><th>Kode</th><th>Produk</th><th>Jumlah</th><th>Aksi</th>
                </tr></thead>
                <tbody>
                @forelse($sales as $s)
                    <tr>
                        <td><input type="checkbox" class="form-check-input sale-checkbox" name="selected_sales[]" value="{{$s->id}}"></td>
                        <td>{{$s->sale_date->format('d-m-Y')}}</td>
                        <td>{{$s->product->code}}</td>
                        <td>{{$s->product->name}}</td>
                        <td>{{$s->quantity}}</td>
                        <td class="text-nowrap">
                            <a href="{{route('sales.edit',$s)}}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form class="d-inline" method="post" action="{{route('sales.destroy',$s)}}">
                                @csrf @method('delete')
                                <button onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penjualan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    {{ $sales->links('pagination::bootstrap-5') }}
    </div>
</form>

<form action="{{ route('sales.destroyAll') }}"
      method="POST"
      id="deleteAllSalesForm">
    @csrf
    @method('DELETE')
</form>

<script>
document.getElementById('selectAll')?.addEventListener('change', function () {
    document.querySelectorAll('.sale-checkbox').forEach(cb => cb.checked = this.checked);
});
function confirmDeleteAllSales() {

    @if($sales->total() == 0)
        alert('Tidak ada data penjualan yang dapat dihapus.');
        return;
    @endif

    if (confirm('Yakin ingin menghapus SEMUA data penjualan? Tindakan ini tidak dapat dibatalkan.')) {
        document.getElementById('deleteAllSalesForm').submit();
    }
}
function confirmBulkDelete() {
    const checked = document.querySelectorAll('.sale-checkbox:checked').length;
    if (!checked) {
        alert('Pilih minimal satu data penjualan.');
        return false;
    }
    return confirm(`Hapus ${checked} data penjualan yang dipilih?`);
}
</script>
@endsection
