@extends('halaman.admin.app')
@section('title', 'Penggunaan')

@section('content')

    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>

    <!-- breadcrumb -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Penggunaan</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Pages</a></li>
                        <li class="breadcrumb-item active">Penggunaan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Penggunaan</h5>
                <a class="btn btn-primary" href="{{ url('/penggunaan/create') }}">
                    <i class="ti ti-plus"></i> Tambah Penggunaan
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Periode</th>
                                <th>Meter Awal</th>
                                <th>Meter Akhir</th>
                                <th>Status Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($penggunaan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->pelanggan->nama_pelanggan }}</td>
                                    <td>{{ $item->nama_bulan }} {{ $item->tahun }}</td>
                                    <td>{{ $item->meter_awal }}</td>
                                    <td>{{ $item->meter_akhir }}</td>

                                    {{-- STATUS --}}
                                    <td>
                                        @if (!$item->tagihan)
                                            <span class="badge bg-secondary">Belum Ditagih</span>
                                        @elseif ($item->tagihan->status_pembayaran == 0)
                                            <span class="badge bg-danger">Belum Bayar</span>
                                        @elseif ($item->tagihan->status_pembayaran == 1)
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                        @elseif ($item->tagihan->status_pembayaran == 2)
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif ($item->tagihan->status_pembayaran == 3)
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">

                                            {{-- TAGIH --}}
                                            @if (!$item->tagihan)
                                                <form action="{{ url('/tagihan/store/' . $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Buat tagihan?')">
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary">Tagih</button>
                                                </form>
                                            @endif

                                            {{-- VERIFIKASI --}}
                                            @if ($item->tagihan && $item->tagihan->status_pembayaran == 1)
                                                {{-- Show bukti if available --}}
                                                @if ($item->tagihan->bukti_pembayaran)
                                                    <a href="{{ url('/admin/pembayaran/download/' . $item->tagihan->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        Lihat Bukti
                                                    </a>
                                                @endif

                                                <form
                                                    action="{{ url('/admin/pembayaran/verifikasi/' . $item->tagihan->id) }}"
                                                    method="POST" style="display:inline-block;"
                                                    onsubmit="return confirm('Setujui pembayaran ini?')">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approve">
                                                    <button class="btn btn-sm btn-success">Setujui</button>
                                                </form>

                                                <form
                                                    action="{{ url('/admin/pembayaran/verifikasi/' . $item->tagihan->id) }}"
                                                    method="POST" style="display:inline-block;"
                                                    onsubmit="return confirm('Tolak bukti pembayaran ini?')">
                                                    @csrf
                                                    <input type="hidden" name="action" value="reject">
                                                    <button class="btn btn-sm btn-danger">Tolak</button>
                                                </form>
                                            @endif

                                            {{-- EDIT & HAPUS (jika belum ditagih) --}}
                                            @if (!$item->tagihan)
                                                <a href="{{ url('/penggunaan/edit/' . $item->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>

                                                <form action="{{ url('/penggunaan/delete/' . $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Hapus data?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
