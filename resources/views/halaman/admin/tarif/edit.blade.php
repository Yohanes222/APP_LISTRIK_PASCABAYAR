@extends('halaman.admin.app')
@section('title', 'Edit Tarif')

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
                      @if ($errors->any())
                          <div class="alert alert-danger alert-dismissible fade show">
                              <ul class="mb-0">
                                  @foreach ($errors->all() as $error)
                                      <li>{{ $error }}</li>
                                  @endforeach
                              </ul>
                              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>
                      @endif

                        <!-- Start of the Form -->
                        <form method="POST" action="{{ url('/tarif/update/'. $tarif->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="inputEmail" class="form-label">Edit Daya</label>
                                <input type="number" class="form-control" name="daya" value="{{ old('daya', $tarif->daya) }}" required readonly>
                                <div id="emailHelp" class="form-text">Masukan Daya</div>
                            </div>
                            <div class="mb-3">
                                <label for="inputPassword" class="form-label">Edit Tarif Per Kwh</label>
                                <input type="number" class="form-control" name="tarif_per_kwh" value="{{ old('tarif_per_kwh', $tarif->tarif_per_kwh) }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                        <!-- End of the Form -->
                    </div>
                </div>
        </div>
      </div>

@endsection