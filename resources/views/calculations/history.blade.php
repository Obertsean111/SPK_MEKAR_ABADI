@extends('layouts.app')


@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h3 class="mb-1">Riwayat Ranking</h3>
        <p class="text-muted mb-0">Daftar seluruh hasil ROC-SAW yang pernah disimpan berdasarkan periode pengamatan.</p>
    </div>
    @if(auth()->user()->role === 'ppic')
    <a href="{{ route('calculation.index') }}" class="btn btn-dark">Buat Perhitungan</a>
    @endif
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th><th>Waktu Perhitungan & Periode</th><th>Jumlah Produk</th><th>Prioritas 1</th><th>Nilai</th><th>Prioritas 2</th><th>Nilai</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($calculations as $calculation)
                @php($ranking = collect($calculation->results_snapshot)->sortBy('rank')->values())
                @php($first = $ranking->get(0))
                @php($second = $ranking->get(1))
                <tr>
                    <td>{{ $calculations->firstItem() + $loop->index }}</td>
<td>
    <strong>
        {{ $calculation->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y') }}
    </strong>
    <br>
    <span class="text-muted">
        {{ $calculation->created_at->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB
    </span>
</td>
                    <td>{{ $ranking->count() }}</td>
                    <td>{{ $first['code'] ?? '-' }}<br><small>{{ $first['name'] ?? '-' }}</small></td>
                    <td>{{ isset($first['score']) ? number_format($first['score'], 4, ',', '.') : '-' }}</td>
                    <td>{{ $second['code'] ?? '-' }}<br><small>{{ $second['name'] ?? '-' }}</small></td>
                    <td>{{ isset($second['score']) ? number_format($second['score'], 4, ',', '.') : '-' }}</td>
                    <td><a href="{{ route('results.show', $calculation) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat perhitungan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($calculations->hasPages())
        <div class="mt-3">{{ $calculations->links() }}</div>
    @endif
</div>
@endsection
