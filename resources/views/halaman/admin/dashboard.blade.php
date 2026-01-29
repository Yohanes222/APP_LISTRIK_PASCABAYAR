@extends('halaman.admin.app')
@section('title', 'Dashboard')

@section('content')

    {{-- TOGGLE DARK MODE --}}
    <div class="d-flex justify-content-end mb-4">
        <button id="toggleDark" class="btn btn-light rounded-pill shadow-sm">
            <i class="bi bi-moon-fill me-1"></i> Dark Mode
        </button>
    </div>

    {{-- HEADER --}}
    <div class="page-header mb-4">
        <h4 class="fw-bold text-white mb-1">Dashboard</h4>
        <p class="text-white-50 mb-0">Ringkasan data aplikasi pembayaran listrik</p>
    </div>

    {{-- STAT CARDS --}}
    <div class="row g-4 mb-4">

        {{-- Total Pelanggan --}}
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-primary text-white shadow-lg border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="ms-3">
                        <small class="opacity-75">Total Pelanggan</small>
                        <h4 class="fw-bold mb-0">{{ $total_pelanggan }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pembayaran --}}
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-success text-white shadow-lg border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="ms-3">
                        <small class="opacity-75">Pembayaran Bulan Ini</small>
                        <h4 class="fw-bold mb-0">
                            Rp {{ number_format($pembayaranBulanIni ?? 0, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sudah Lunas --}}
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-success text-white shadow-lg border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="ms-3">
                        <small class="opacity-75">Tagihan Lunas</small>
                        <h4 class="fw-bold mb-0">{{ $tagihansudahLunas }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Belum Lunas --}}
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-danger text-white shadow-lg border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                    </div>
                    <div class="ms-3">
                        <small class="opacity-75">Belum Lunas</small>
                        <h4 class="fw-bold mb-0">{{ $tagihanBelumLunas }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="row g-4">

        {{-- CHART --}}
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-4 h-100">
                <div class="card-header bg-white fw-semibold">
                    Grafik Pembayaran Bulanan
                </div>
                <div class="card-body">
                    <canvas id="chartPembayaran" height="120"></canvas>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="col-lg-4">
            <div class="card shadow border-0 rounded-4 h-100">
                <div class="card-header bg-white fw-semibold">
                    Tagihan Terbaru
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3">Nama</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tagihanTerbaru as $t)
                                <tr>
                                    <td class="px-3 py-2">
                                        {{ $t->pelanggan->nama_pelanggan }}
                                    </td>
                                    <td>
                                        @if ($t->status_pembayaran)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Sudah Lunas
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">
                                        Tidak ada data
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- STYLE --}}
    <style>
        .page-header {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            padding: 24px;
            border-radius: 16px;
        }

        .stat-card {
            border-radius: 16px;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #198754, #146c43);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, #dc3545, #b02a37);
        }

        /* DARK MODE */
        body.dark-mode {
            background: #0f172a;
            color: #e5e7eb;
        }

        body.dark-mode .card,
        body.dark-mode .card-header {
            background: #1e293b;
            color: #e5e7eb;
        }

        body.dark-mode .table-light {
            background: #334155;
        }
    </style>

    {{-- CHART --}}
    <script>
        new Chart(document.getElementById('chartPembayaran'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($bulan) !!},
                datasets: [{
                    data: {!! json_encode($totalPembayaranPerBulan) !!},
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

@endsection
