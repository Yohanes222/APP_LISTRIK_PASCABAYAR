@extends('halaman.admin.app')
@section('title', 'Tarif')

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
                <li class="breadcrumb-item" aria-current="page">Tarif</li>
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
                    <h5 class="mb-0">Data Tarif</h5>

                    <a class="btn btn-primary" href="{{ url('/tarif/create') }}">
                        <i class="ti ti-plus"></i> Tambah Tarif
                    </a>

                </div>


                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered datatable" style="width:100%">
                            <thead>
                                <tr>
                                <th>No</th>
                                <th>Daya (VA)</th>
                                <th>Tarif Per Kwh</th>
                                <th>Jumlah Pelanggan</th>
                                <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($tarif as $tarifs)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $tarifs->daya }}</td>
                                    <td>Rp {{ number_format($tarifs->tarif_per_kwh, 0, ',', '.') }}</td>
                                    <td>{{ $tarifs->pelanggan_count }}</td>
                                    <td>
                                        <a class="btn btn-primary" href="{{ url('/tarif/edit/'. $tarifs->id) }}">
                                            <i class="ti ti-pencil"></i> Edit Tarif
                                        </a>

                                        <form action="{{ url('/tarif/delete/' . $tarifs->id) }}"
                                            method="POST"
                                            style="display:inline-block"
                                            onsubmit="return confirm('Yakin mau hapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">
                                                <i class="ti ti-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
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