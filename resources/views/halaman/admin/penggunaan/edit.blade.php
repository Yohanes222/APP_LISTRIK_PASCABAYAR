@extends('halaman.admin.app')
@section('title', 'Tambah Tarif')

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
                <h5 class="m-b-10">Tarif</h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                <li class="breadcrumb-item" aria-current="page">Edit Tarif</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- [ breadcrumb ] end -->
      <!-- [ Main Content ] start -->
      <div class="container-fluid">
        <!-- [ sample-page ] start -->
        <div class="container-fluid pt-4">
            <div class="card shadow-lg">
                    <div class="card-header">
                        <h4 class="mb-0">Edit Tarif</h4>
                    </div>
                    <div class="card-body">
                        {{-- ALERT ERROR CUSTOM --}}
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Gagal!</strong> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- ALERT VALIDATION ERROR --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Perhatian!</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Start of the Form -->
                        <form method="POST" action="{{ url('/penggunaan/update/' . $penggunaan->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- ALERT ERROR --}}
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            {{-- ALERT SUCCESS --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            {{-- ID PELANGGAN (TIDAK BOLEH DIUBAH) --}}
                            <div class="mb-3">
                                <label class="form-label">Nama Pelanggan</label>
                                <input type="text" class="form-control" 
                                    value="{{ $penggunaan->pelanggan->nama_pelanggan }}" 
                                    readonly>

                                {{-- hidden supaya tetap terkirim --}}
                                <input type="hidden" name="id_pelanggan" 
                                    value="{{ old('id_pelanggan', $penggunaan->id_pelanggan) }}">
                            </div>

                            <div class="row">
                                {{-- BULAN --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Bulan</label>
                                    <select class="form-select" disabled>
                                        @php
                                            $bulanList = [
                                                1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
                                                5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
                                                9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
                                            ];
                                        @endphp
                                        @foreach ($bulanList as $key => $nama)
                                            <option value="{{ $key }}"
                                                {{ old('bulan', $penggunaan->bulan) == $key ? 'selected' : '' }}>
                                                {{ $nama }}
                                            </option>
                                        @endforeach
                                    </select>

                                    {{-- hidden --}}
                                    <input type="hidden" name="bulan" 
                                        value="{{ old('bulan', $penggunaan->bulan) }}">
                                </div>

                                {{-- TAHUN --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Tahun</label>
                                    <input type="number" class="form-control" 
                                        value="{{ old('tahun', $penggunaan->tahun) }}" readonly>

                                    <input type="hidden" name="tahun" 
                                        value="{{ old('tahun', $penggunaan->tahun) }}">
                                </div>
                            </div>

                            <div class="row">
                                {{-- METER AWAL --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Meteran Awal</label>
                                    <input type="number" name="meter_awal"
                                        class="form-control @error('meter_awal') is-invalid @enderror"
                                        value="{{ old('meter_awal', $penggunaan->meter_awal) }}"
                                        min="0">

                                    @error('meter_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- METER AKHIR --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Meteran Akhir</label>
                                    <input type="number" name="meter_akhir"
                                        class="form-control @error('meter_akhir') is-invalid @enderror"
                                        value="{{ old('meter_akhir', $penggunaan->meter_akhir) }}"
                                        min="0">

                                    @error('meter_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Update Data
                            </button>
                        </form>

                        <!-- End of the Form -->
                    </div>
                </div>
        </div>
      </div>

@endsection