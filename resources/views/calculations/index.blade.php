@extends('layouts.app')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h3 class="mb-1">Perhitungan ROC-SAW</h3>
        <p class="text-muted mb-0">
            Pilih periode pengamatan. Sistem akan mengambil transaksi pada periode tersebut,
            menghitung C1–C4, kemudian menjalankan ROC-SAW.
        </p>
    </div>

    <a href="{{ route('calculation.history') }}" class="btn btn-outline-dark">
        Riwayat Ranking
    </a>
</div>


{{-- =========================================================
     PERIODE PERHITUNGAN
========================================================= --}}
<div class="card p-4 mb-4">

    <h5 class="mb-3">Periode Perhitungan</h5>

    <form
        method="POST"
        action="{{ route('calculation.run') }}"
        id="calculationForm"
        class="row g-3 align-items-end"
    >

        @csrf

        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>

            <input
                type="date"
                name="period_start"
                value="{{ $result['start'] }}"
                class="form-control"
                required
            >
        </div>

        <div class="col-md-4">
            <label class="form-label">Tanggal Akhir</label>

            <input
                type="date"
                name="period_end"
                value="{{ $result['end'] }}"
                class="form-control"
                required
            >
        </div>

        <div class="col-md-4">
            <button
                type="submit"
                class="btn btn-dark w-100"
                id="calculateButton"
            >
                <span id="buttonText">
                    Hitung & Simpan Ranking
                </span>

                <span
                    id="buttonLoading"
                    class="d-none"
                >
                    <span
                        class="spinner-border spinner-border-sm me-2"
                        role="status"
                    ></span>
                    Sedang menghitung...
                </span>
            </button>
        </div>

    </form>

    {{-- Pesan hasil proses --}}
    <div
        id="calculationMessage"
        class="alert d-none mt-3 mb-0"
    ></div>

</div>


{{-- =========================================================
     BOBOT ROC
========================================================= --}}
<div class="card p-4 mb-4">

    <div class="d-flex justify-content-between">
        <h5>Bobot ROC</h5>

        <span class="text-muted">
            C1 &gt; C2 &gt; C3 &gt; C4
        </span>
    </div>

    <table class="table table-sm mt-2 mb-0">

        <thead>
            <tr>
                <th>Kode</th>
                <th>Kriteria</th>
                <th>Jenis</th>
                <th>Rank</th>
                <th>Bobot ROC</th>
            </tr>
        </thead>

        <tbody id="criteriaTableBody">

            @foreach($result['criteria'] as $c)

                <tr>
                    <td>{{ $c->code }}</td>

                    <td>{{ $c->name }}</td>

                    <td>{{ ucfirst($c->type) }}</td>

                    <td>{{ $c->rank }}</td>

                    <td class="fw-bold">
                        {{ number_format($c->calc_weight, 4, ',', '.') }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

</div>


{{-- =========================================================
     PERINGATAN STOK
========================================================= --}}
<div
    id="missingStockAlert"
    class="{{ count($result['missingStocks']) > 0 ? '' : 'd-none' }}"
>

    <div class="alert alert-warning">

        <strong>Perhatian:</strong>

        beberapa produk memiliki penjualan tetapi belum memiliki
        snapshot stok yang lengkap untuk periode ini.

        <div id="missingStockContent">

            @if(count($result['missingStocks']) > 0)

                <ul class="mb-0 mt-2">

                    @foreach($result['missingStocks'] as $m)

                        <li>
                            {{ $m['code'] }} -
                            {{ $m['name'] }}

                            (stok awal:
                            {{ $m['opening_found'] ? 'ada' : 'belum ada' }},

                            stok akhir:
                            {{ $m['closing_found'] ? 'ada' : 'belum ada' }})
                        </li>

                    @endforeach

                </ul>

            @endif

        </div>

    </div>

</div>


{{-- =========================================================
     MATRIKS KEPUTUSAN
========================================================= --}}
<div class="card p-4 mb-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h5 class="mb-1">
                Matriks Keputusan
            </h5>

            <small
                class="text-muted"
                id="decisionPeriod"
            >
                Periode:
                {{ \Carbon\Carbon::parse($result['start'])->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::parse($result['end'])->format('d/m/Y') }}
            </small>
        </div>

    </div>

    <div class="table-responsive">

        <table class="table table-sm align-middle">

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Produk</th>
                    <th>C1</th>
                    <th>C2</th>
                    <th>Stok Awal</th>
                    <th>Stok Akhir</th>
                    <th>Rata-rata Stok</th>
                    <th>C3</th>
                    <th>C4</th>
                </tr>
            </thead>

            <tbody id="decisionTableBody">

                @forelse($result['rows'] as $r)

                    <tr>

                        <td>{{ $r['product']->code }}</td>

                        <td>{{ $r['product']->name }}</td>

                        <td>
                            {{ number_format($r['C1'], 2, ',', '.') }}
                        </td>

                        <td>
                            {{ $r['C2'] }}
                        </td>

                        <td>
                            {{ number_format($r['opening_stock'], 2, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($r['closing_stock'], 2, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($r['average_stock'], 2, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($r['C3'], 4, ',', '.') }}
                        </td>

                        <td>
                            Rp
                            {{ number_format($r['C4'], 2, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="9"
                            class="text-center text-muted py-4"
                        >
                            Tidak ada produk aktif pada periode ini.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- =========================================================
     NORMALISASI & NILAI PREFERENSI
========================================================= --}}
<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h5 class="mb-1">
                Normalisasi & Nilai Preferensi
            </h5>

            <small
                class="text-muted"
                id="normalizationPeriod"
            >
                Hasil perhitungan ROC-SAW
            </small>
        </div>

    </div>

    <div class="table-responsive">

        <table class="table table-sm align-middle">

            <thead>

                <tr>
                    <th>Rank</th>
                    <th>Kode</th>
                    <th>N C1</th>
                    <th>N C2</th>
                    <th>N C3</th>
                    <th>N C4</th>
                    <th>Nilai V</th>
                </tr>

            </thead>

            <tbody id="normalizationTableBody">

                @foreach($result['rows'] as $r)

                    <tr>

                        <td>
                            <span class="badge text-bg-dark">
                                {{ $r['rank'] }}
                            </span>
                        </td>

                        <td>
                            {{ $r['product']->code }}
                        </td>

                        <td>
                            {{ number_format($r['N_C1'], 4, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($r['N_C2'], 4, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($r['N_C3'], 4, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($r['N_C4'], 4, ',', '.') }}
                        </td>

                        <td class="fw-bold">
                            {{ number_format($r['score'], 4, ',', '.') }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('calculationForm');

    const button = document.getElementById('calculateButton');

    const buttonText = document.getElementById('buttonText');

    const buttonLoading = document.getElementById('buttonLoading');

    const message = document.getElementById('calculationMessage');

    const decisionTableBody =
        document.getElementById('decisionTableBody');

    const normalizationTableBody =
        document.getElementById('normalizationTableBody');

    const missingStockAlert =
        document.getElementById('missingStockAlert');

    const missingStockContent =
        document.getElementById('missingStockContent');

    const decisionPeriod =
        document.getElementById('decisionPeriod');

    const normalizationPeriod =
        document.getElementById('normalizationPeriod');


    /*
    |--------------------------------------------------------------------------
    | Format angka
    |--------------------------------------------------------------------------
    */

    function formatNumber(value, decimal = 2) {

        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: decimal,
            maximumFractionDigits: decimal
        }).format(Number(value ?? 0));

    }


    /*
    |--------------------------------------------------------------------------
    | Format tanggal
    |--------------------------------------------------------------------------
    */

    function formatDate(dateString) {

        const date = new Date(dateString + 'T00:00:00');

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });

    }


    /*
    |--------------------------------------------------------------------------
    | Tampilkan pesan
    |--------------------------------------------------------------------------
    */

    function showMessage(text, type = 'success') {

        message.className =
            'alert alert-' + type + ' mt-3 mb-0';

        message.textContent = text;

        message.classList.remove('d-none');

    }


    /*
    |--------------------------------------------------------------------------
    | Loading button
    |--------------------------------------------------------------------------
    */

    function setLoading(loading) {

        button.disabled = loading;

        if (loading) {

            buttonText.classList.add('d-none');

            buttonLoading.classList.remove('d-none');

        } else {

            buttonText.classList.remove('d-none');

            buttonLoading.classList.add('d-none');

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Render Matriks Keputusan
    |--------------------------------------------------------------------------
    */

    function renderDecisionTable(rows) {

        if (!rows || rows.length === 0) {

            decisionTableBody.innerHTML = `
                <tr>
                    <td colspan="9"
                        class="text-center text-muted py-4">
                        Tidak ada produk aktif pada periode ini.
                    </td>
                </tr>
            `;

            return;
        }


        decisionTableBody.innerHTML = rows.map(row => `

            <tr>

                <td>${row.code}</td>

                <td>${row.name}</td>

                <td>${formatNumber(row.C1, 2)}</td>

                <td>${formatNumber(row.C2, 0)}</td>

                <td>${formatNumber(row.opening_stock, 2)}</td>

                <td>${formatNumber(row.closing_stock, 2)}</td>

                <td>${formatNumber(row.average_stock, 2)}</td>

                <td>${formatNumber(row.C3, 4)}</td>

                <td>Rp ${formatNumber(row.C4, 2)}</td>

            </tr>

        `).join('');

    }


    /*
    |--------------------------------------------------------------------------
    | Render Normalisasi & Nilai V
    |--------------------------------------------------------------------------
    */

    function renderNormalizationTable(rows) {

        if (!rows || rows.length === 0) {

            normalizationTableBody.innerHTML = `
                <tr>
                    <td colspan="7"
                        class="text-center text-muted py-4">
                        Belum ada hasil perhitungan.
                    </td>
                </tr>
            `;

            return;
        }


        normalizationTableBody.innerHTML = rows.map(row => `

            <tr>

                <td>
                    <span class="badge text-bg-dark">
                        ${row.rank}
                    </span>
                </td>

                <td>${row.code}</td>

                <td>${formatNumber(row.N_C1, 4)}</td>

                <td>${formatNumber(row.N_C2, 4)}</td>

                <td>${formatNumber(row.N_C3, 4)}</td>

                <td>${formatNumber(row.N_C4, 4)}</td>

                <td class="fw-bold">
                    ${formatNumber(row.score, 4)}
                </td>

            </tr>

        `).join('');

    }


    /*
    |--------------------------------------------------------------------------
    | Render Produk yang belum memiliki stok
    |--------------------------------------------------------------------------
    */

    function renderMissingStocks(missingStocks) {

        if (!missingStocks || missingStocks.length === 0) {

            missingStockAlert.classList.add('d-none');

            missingStockContent.innerHTML = '';

            return;
        }


        missingStockAlert.classList.remove('d-none');


        missingStockContent.innerHTML = `

            <ul class="mb-0 mt-2">

                ${missingStocks.map(item => `

                    <li>

                        ${item.code} - ${item.name}

                        (stok awal:
                        ${item.opening_found ? 'ada' : 'belum ada'},

                        stok akhir:
                        ${item.closing_found ? 'ada' : 'belum ada'})

                    </li>

                `).join('')}

            </ul>

        `;

    }


    /*
    |--------------------------------------------------------------------------
    | Submit Form tanpa reload halaman
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();


        setLoading(true);


        message.classList.add('d-none');


        const formData = new FormData(form);


        try {

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {

                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'input[name="_token"]'
                        ).value,

                    'Accept': 'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest'

                },

                body: formData

            });


            const data = await response.json();


            /*
            |--------------------------------------------------------------------------
            | Jika terjadi error
            |--------------------------------------------------------------------------
            */

            if (!response.ok || !data.success) {

                showMessage(
                    data.message ||
                    'Terjadi kesalahan saat melakukan perhitungan.',
                    'danger'
                );

                renderMissingStocks(
                    data.missingStocks || []
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Tampilkan hasil
            |--------------------------------------------------------------------------
            */

            renderDecisionTable(data.rows);

            renderNormalizationTable(data.rows);

            renderMissingStocks(data.missingStocks);


            /*
            |--------------------------------------------------------------------------
            | Update periode pada tabel
            |--------------------------------------------------------------------------
            */

            decisionPeriod.textContent =
                'Periode: ' +
                formatDate(data.start) +
                ' - ' +
                formatDate(data.end);

            normalizationPeriod.textContent =
                'Periode: ' +
                formatDate(data.start) +
                ' - ' +
                formatDate(data.end);


            /*
            |--------------------------------------------------------------------------
            | Pesan sukses
            |--------------------------------------------------------------------------
            */

            showMessage(
                data.message +
                ' Hasil perhitungan ditampilkan pada tabel di bawah.',
                'success'
            );


            /*
            |--------------------------------------------------------------------------
            | Scroll sedikit ke hasil
            |--------------------------------------------------------------------------
            */

            setTimeout(function () {

                document
                    .getElementById('decisionTableBody')
                    .closest('.card')
                    .scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

            }, 100);


        } catch (error) {

            console.error(error);

            showMessage(
                'Terjadi kesalahan koneksi atau server. Silakan coba lagi.',
                'danger'
            );

        } finally {

            setLoading(false);

        }

    });

});

</script>

@endsection