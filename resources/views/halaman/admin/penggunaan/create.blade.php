@extends('halaman.admin.app')
@section('title', 'Tambah Penggunaan')

@section('content')

    <div class="container-fluid pt-4">
        <div class="card shadow">
            <div class="card-header">
                <h4>Tambah Penggunaan</h4>
            </div>

            <div class="card-body">

                <form method="GET" action="{{ url('/penggunaan/create') }}">
                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="id_pelanggan" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}"
                                    {{ request('id_pelanggan') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_pelanggan }} - {{ $p->nomor_kwh }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <form action="{{ url('/penggunaan/store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_pelanggan" value="{{ request('id_pelanggan') }}">

                    <div class="mb-3">
                        <label class="form-label">Meter Awal</label>
                        <input type="number" class="form-control" value="{{ $meter_awal }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Meter Akhir</label>
                        <input type="number" name="meter_akhir" class="form-control" required min="{{ $meter_awal }}">
                    </div>

                    <select name="bulan" class="form-select" required>
                        <option value="" aria-readonly="">-- Pilih Bulan --</option>
                        @php
                            $bulan = [
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember',
                            ];
                        @endphp

                        @foreach ($bulan as $key => $nama)
                            <option value="{{ $key }}">{{ $nama }}</option>
                        @endforeach

                        <div class="mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-sm btn-primary px-4">
                                Simpan
                            </button>
                        </div>
                </form>

            </div>
        </div>
    </div>

@endsection
