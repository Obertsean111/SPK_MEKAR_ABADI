@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="dashboard-header-box">
        <h3 class="mb-1">Dashboard</h3>

        <p class="text-muted mb-0 fw-bold">
            Periode:
            {{ \Carbon\Carbon::parse($start)->translatedFormat('d F Y') }}
            –
            {{ \Carbon\Carbon::parse($end)->translatedFormat('d F Y') }}
        </p>
    </div>

    <a href="{{ route('calculation.index', ['period_start' => $start, 'period_end' => $end]) }}"
       class="btn btn-primary">
        Perhitungan ROC-SAW
    </a>
</div>

{{-- FILTER PERIODE --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('dashboard') }}">

        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label for="period_start" class="form-label fw-bold">
                    Tanggal Mulai
                </label>

                <input type="date"
                       id="period_start"
                       name="period_start"
                       class="form-control"
                       value="{{ $start }}"
                       required>
            </div>

            <div class="col-md-4">
                <label for="period_end" class="form-label fw-bold">
                    Tanggal Akhir
                </label>

                <input type="date"
                       id="period_end"
                       name="period_end"
                       class="form-control"
                       value="{{ $end }}"
                       required>
            </div>

            <div class="col-md-4 d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Tampilkan
                </button>

                <a href="{{ route('dashboard') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </div>

    </form>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted fw-bold">Total Produk</div>
            <h2>{{ $products }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted fw-bold">Produk Alternatif Aktif</div>
            <h2>{{ $active }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted fw-bold">Jumlah Transaksi</div>
            <h2>{{ $sales }}</h2>
        </div>
    </div>

</div>

<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h5 class="mb-0">
            Prioritas Restock Periode Terpilih
        </h5>

        <a href="{{ route('calculation.history') }}"
           class="btn btn-outline-secondary btn-sm">
            Riwayat Ranking
        </a>

    </div>

    @if(count($top) > 0)

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Kode</th>
                        <th>Produk</th>
                        <th>Nilai SAW</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($top as $r)

                        <tr>
                            <td>{{ $r['rank'] }}</td>
                            <td>{{ $r['product']->code }}</td>
                            <td>{{ $r['product']->name }}</td>

                            <td>
                                {{ number_format($r['score'], 4, ',', '.') }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="alert alert-warning mb-0">
            Tidak ada produk aktif pada periode yang dipilih.
        </div>

    @endif

</div>
<div class="card p-4 mt-4">
    <div class="mb-3">
        <h5 class="mb-1">Grafik Prioritas Restock</h5>
        <p class="text-muted mb-0">
            Perbandingan nilai akhir SAW berdasarkan periode yang dipilih.
        </p>
    </div>

    <div style="height: 400px;">
        <canvas id="rankingChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const rankingLabels = @json(
        collect($top)->map(fn($r) => $r['product']->name)->values()
    );

    const rankingScores = @json(
        collect($top)->map(fn($r) => round($r['score'], 4))->values()
    );

    const ctx = document.getElementById('rankingChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: rankingLabels,
            datasets: [{
                label: 'Nilai SAW',
                data: rankingScores,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    max: 1,
                    title: {
                        display: true,
                        text: 'Nilai SAW'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Produk'
                    }
                }
            },

            plugins: {
                legend: {
                    display: true
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Nilai SAW: ' +
                                Number(context.raw).toFixed(4);
                        }
                    }
                }
            }
        }
    });
</script>

@endsection