@extends('halaman.user.app')
@section('title', 'Bayar')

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
                        <h5 class="m-b-10">Bayar</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                        <li class="breadcrumb-item" aria-current="page">Bayar</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <!-- [ Main Content ] start -->
    <div class="container-fluid">
        <!-- [ sample-page ] start -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Tagihan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered datatable" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Periode</th>
                                    <th>Meter Awal</th>
                                    <th>Meter Akhir</th>
                                    <th>Tagihan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penggunaan as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ \Carbon\Carbon::create()->month($item->bulan)->translatedFormat('F') }}
                                            {{ $item->tahun }}
                                        </td>

                                        <td>{{ $item->meter_awal }}</td>
                                        <td>{{ $item->meter_akhir }}</td>

                                        <td>
                                            Rp
                                            {{ number_format(
                                                ($item->meter_akhir - $item->meter_awal) * $item->pelanggan->tarif->tarif_per_kwh,
                                                0,
                                                ',',
                                                '.',
                                            ) }}
                                        </td>

                                        <td>
                                            @if ($item->tagihan && $item->tagihan->status_pembayaran == 2)
                                                <span class="badge bg-success">Lunas</span>
                                            @elseif ($item->tagihan && $item->tagihan->status_pembayaran == 1)
                                                <span class="badge bg-info">Menunggu Proses</span>
                                            @else
                                                <span class="badge bg-danger">Belum Bayar</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($item->tagihan && $item->tagihan->status_pembayaran == 0)
                                                <a href="{{ url('/pembayaran/pelanggan/' . $item->tagihan->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Bayar
                                                </a>
                                            @elseif ($item->tagihan && in_array($item->tagihan->status_pembayaran, [1, 2]))
                                                <a href="{{ url('/pembayaran/pelanggan/struk/' . $item->tagihan->pembayaran->id) }}"
                                                    class="btn btn-sm btn-success">
                                                    Lihat Struk
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada Tagihan</span>
                                            @endif
                                        </td>
                                        {{-- <td>
                                            @if ($item->tagihan && $item->tagihan->status_pembayaran == 0)
                                                <form action="{{ url('/pembayaran/upload-bukti/' . $item->tagihan->id) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf

                                                    <div class="input-group input-group-sm">
                                                        <input type="file" name="bukti_pembayaran" class="form-control"
                                                            accept="image/*,.pdf" required>
                                                        <button class="btn btn-success" type="submit">
                                                            Upload
                                                        </button>
                                                    </div>
                                                </form>
                                            @elseif ($item->tagihan && $item->tagihan->status_pembayaran == 1)
                                                @if ($item->tagihan->pembayaran->bukti_pembayaran)
                                                    <a href="{{ asset('storage/bukti_pembayaran/' . $item->tagihan->pembayaran->bukti_pembayaran) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                                        Lihat Bukti
                                                    </a>
                                                @else
                                                    <span class="text-muted">Tidak ada bukti</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td> --}}

                                    </tr>
                                @endforeach
                            </tbody>


                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>

@endsection
