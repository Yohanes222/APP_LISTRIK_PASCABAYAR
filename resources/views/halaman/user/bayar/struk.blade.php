@extends('halaman.user.app')
@section('title', 'Struk Pembayaran')

@section('content')
    <div class="container my-5">
        <div class="card shadow">
            <div class="card-body px-5 py-4">

                <h3 class="fw-bold text-center mb-4">Struk Pembayaran Listrik</h3>

                <hr>

                <p><strong>Nama:</strong> {{ $pembayaran->pelanggan->nama_pelanggan }}</p>
                <p><strong>No KWH:</strong> {{ $pembayaran->pelanggan->nomor_kwh }}</p>
                <p><strong>Periode:</strong>
                    {{ \Carbon\Carbon::create()->month($pembayaran->bulan)->translatedFormat('F') }}
                    {{ $pembayaran->tagihan->tahun }}
                </p>
                <p>Catatan:{{ $pembayaran->tagihan->catatan_pembayaran }}</p>

                <hr>

                <table class="table table-sm table-borderless mb-3">
                    <p><strong>Bank:</strong> {{ strtoupper($bank) }}</p>
                    <p><strong>No Virtual Account:</strong> {{ $virtualAccount }}</p>
                </table>

                <hr>

                <table class="table">
                    <tr>
                        <td>Pemakaian</td>
                        <td class="text-end">
                            {{ $pembayaran->tagihan->jumlah_meter }} kWh
                        </td>
                    </tr>
                    <tr>
                        <td>Biaya Admin</td>
                        <td class="text-end">
                            Rp {{ number_format($pembayaran->biaya_admin, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr class="fw-bold">
                        <td>Total Bayar</td>
                        <td class="text-end text-success">
                            Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>

                <p class="text-muted">
                    Dibayar pada:
                    {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d M Y') }}

                </p>

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-outline-primary">
                        Cetak Struk
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection
    