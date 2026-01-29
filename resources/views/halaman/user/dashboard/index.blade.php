@extends('halaman.user.app')
@section('title', 'Dashboard')

@section('content')
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>

    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Home</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Home</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <!-- [ Main Content ] start -->
    <div class="card shadow-sm mb-4 border-0 rounded-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="mb-1">Informasi Pelanggan</h4>
                    <p class="text-muted mb-0 small">Detail informasi pelanggan dan penggunaan listrik</p>
                </div>
                <div class="text-end">
                    <small class="text-muted">No. Meter:</small>
                    <h5 class="mb-0 fw-bold">{{ $userPelanggan->nomor_kwh }}</h5>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">Nama Pelanggan</small>
                    <h6 class="mb-0 fw-semibold">{{ $userPelanggan->nama_pelanggan }}</h6>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">Daya Terpasang</small>
                    <h6 class="mb-0 fw-semibold">{{ $userPelanggan->tarif->daya }}</h6>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">Tarif per kWh</small>
                    <h6 class="mb-0 fw-semibold">{{ $userPelanggan->tarif->tarif_per_kwh }}</h6>
                </div>
            </div>

            <hr class="my-4">

            <div>
                <small class="text-muted d-block mb-1">Alamat</small>
                <p class="mb-0">{{ $userPelanggan->alamat }}</p>
            </div>
        </div>
    </div>

    <!-- Ringkasan Tagihan -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <h4 class="mb-4">Ringkasan Tagihan</h4>

            @php
                $totalTagihan = 0;
            @endphp

            @foreach ($userPelanggan->tagihan as $t)
                @if ($t->status_pembayaran == 0)
                    @php
                        $totalTagihan += $t->jumlah_meter * $userPelanggan->tarif->tarif_per_kwh;
                    @endphp
                @endif
            @endforeach


            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary bg-opacity-10 border-0 h-100">
                        <div class="card-body">
                            <small class="text-primary d-block mb-2 fw-semibold">Total Tagihan</small>
                            <h3 class="text-primary mb-1 fw-bold">Rp {{ number_format($totalTagihan ?? 0, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted"></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success bg-opacity-10 border-0 h-100">
                        <div class="card-body">
                            <small class="text-success d-block mb-2 fw-semibold">Penggunaan bulan ini</small>
                            <h3 class="text-success mb-1 fw-bold">{{ $pemakaianBulanIni }}</h3>
                            <small class="text-muted">Periode {{ $periode }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning bg-opacity-10 border-0 h-100">
                        <div class="card-body">
                            <small class="text-warning d-block mb-2 fw-semibold">Status Pembayaran</small>
                            @if ($jumlahBelumBayar > 0)
                                <h3 class="text-warning mb-1 fw-bold">
                                    {{ $jumlahBelumBayar }}
                                </h3>
                                <small class="text-muted">Tagihan belum dibayar</small>
                            @else
                                <h3 class="text-success mb-1 fw-bold">
                                    Tidak ada
                                </h3>
                                <small class="text-muted">Semua tagihan sudah dibayar</small>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Tagihan -->
            <h5 class="mb-3">Riwayat Tagihan</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white rounded-3 overflow-hidden">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-semibold">BULAN</th>
                            <th class="fw-semibold">TAHUN</th>
                            <th class="fw-semibold">JUMLAH PEMAKAIAN</th>
                            <th class="fw-semibold">TAGIHAN</th>
                            <th class="fw-semibold">STATUS</th>
                            <th class="fw-semibold">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihan as $t)
                            <tr>
                                <td>{{ $t->bulan }}</td>
                                <td>{{ $t->tahun }}</td>
                                <td>{{ $t->jumlah_meter }} kWh</td>

                                <td>
                                    Rp
                                    {{ number_format($t->jumlah_meter * $userPelanggan->tarif->tarif_per_kwh, 0, ',', '.') }}
                                </td>


                                <td>
                                    @if ($t->status_pembayaran == 2)
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif ($t->status_pembayaran == 1)
                                        <span class="badge bg-info">Menunggu Proses</span>
                                    @else
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($t->status_pembayaran == 0)
                                        <a href="{{ url('/pembayaran/pelanggan/' . $t->id) }}"
                                            class="btn btn-sm btn-primary">
                                            Bayar
                                        </a>
                                    @elseif (in_array($t->status_pembayaran, [1, 2]))
                                        <a href="{{ url('/pembayaran/pelanggan/struk/' . $t->pembayaran->id) }}"
                                            class="btn btn-sm btn-success">
                                            Lihat Struk
                                        </a>
                                    @else
                                        <span class="badge bg-secondary">Tidak Ada Tagihan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada tagihan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>


                </table>
            </div>
        </div>
    </div>

@endsection
