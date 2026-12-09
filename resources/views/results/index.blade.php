@extends('layouts.app')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h3 class="mb-1">Hasil Prioritas Restock</h3>@if($calculation)<p class="text-muted mb-0">Periode: {{ $calculation->period_start->format('d-m-Y') }} s/d {{ $calculation->period_end->format('d-m-Y') }}</p>@endif</div>@if(auth()->user()->role === 'ppic')<div class="d-flex gap-2"><a href="{{ route('calculation.index') }}" class="btn btn-dark">Perhitungan Baru</a><a href="{{ route('calculation.history') }}" class="btn btn-outline-dark">Riwayat</a></div>@endif</div>
@if(!$calculation)<div class="alert alert-warning">Belum ada hasil perhitungan dari PPIC.</div>@else
@php($results = collect($calculation->results_snapshot)->sortBy('rank'))
<div class="card p-3"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Rank</th><th>Kode</th><th>Produk</th><th>Stok Awal</th><th>Stok Akhir</th><th>Perputaran Stok</th><th>Nilai Akhir</th><th>Prioritas</th></tr></thead><tbody>
@foreach($results as $r)<tr><td><strong>{{ $r['rank'] }}</strong></td><td>{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td>{{ number_format($r['opening_stock'] ?? 0, 2, ',', '.') }}</td><td>{{ number_format($r['closing_stock'] ?? 0, 2, ',', '.') }}</td><td>{{ number_format($r['C3'], 4, ',', '.') }}</td><td>{{ number_format($r['score'], 4, ',', '.') }}</td><td>@if($r['rank'] <= 3)<span class="badge text-bg-success">Prioritas Tinggi</span>@else<span class="badge text-bg-secondary">Prioritas Berikutnya</span>@endif</td></tr>@endforeach
</tbody></table></div></div><div class="alert alert-info mt-3">C3 dihitung dari total penjualan dibagi rata-rata stok periode. Snapshot stok disimpan bersama hasil perhitungan sehingga riwayat ranking tetap konsisten.</div>
@endif
@endsection
