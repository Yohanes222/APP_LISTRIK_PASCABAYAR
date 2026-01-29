<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan | ListrikPay</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom_bg_daftar.css') }}">

    <style>
        .card {
            border-radius: 18px;
        }

        .section-title {
            border-left: 5px solid #0d6efd;
            padding-left: 12px;
        }
    </style>
</head>

<body>

    <section class="min-vh-100 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 col-xl-7">

                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">

                            <!-- Header -->
                            <div class="text-center mb-4">
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Gagal!</strong>
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <span class="text-primary" style="font-size: 4rem;">⚡</span>
                                <h3 class="fw-bold">Pendaftaran Pelanggan</h3>
                                <p class="text-muted small">
                                    Daftarkan akun untuk menggunakan layanan pembayaran listrik
                                </p>
                            </div>

                            <form method="POST" action="{{ url('/daftar/actionDaftar') }}">
                                @csrf

                                <!-- Akun -->
                                <div class="section-block">
                                    <div class="section-title">
                                        <i class="fas fa-user-lock"></i> Informasi Akun
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Username</label>
                                        <input type="text" name="username" class="form-control form-control-lg"
                                            placeholder="Masukkan username">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Password</label>
                                            <input type="password" name="password" class="form-control form-control-lg"
                                                placeholder="Password">
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                                            <input type="password" name="password_confirmation"
                                                class="form-control form-control-lg" placeholder="Ulangi password">
                                        </div>
                                    </div>

                                    <!-- Data Pelanggan -->
                                    <div class="section-block">
                                        <div class="section-title">
                                            <i class="fas fa-id-card"></i> Data Pelanggan
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Nomor Meteran (KWh)</label>
                                                <input type="number" name="nomor_kwh"
                                                    class="form-control form-control-lg"
                                                    placeholder="Contoh: 1234567890">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Nama Pelanggan</label>
                                                <input type="text" name="nama_pelanggan"
                                                    class="form-control form-control-lg" placeholder="Nama lengkap">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Alamat Lengkap</label>
                                            <textarea name="alamat" rows="3" class="form-control form-control-lg" placeholder="Alamat lengkap pelanggan"></textarea>
                                        </div>

                                        <!-- Tarif -->
                                        <div class="mb-4">
                                            <label class="form-label fw-semibold">Tarif Listrik</label>
                                            <select name="id_tarif" class="form-select form-select-lg">
                                                <option disabled selected>Pilih tarif listrik</option>
                                                @foreach ($tarif as $t)
                                                    <option value="{{ $t->id }}">
                                                        {{ $t->daya }} VA — Rp
                                                        {{ number_format($t->tarif_per_kwh) }}/kWh
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Submit -->
                                        <div class="d-grid mt-4">
                                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                                <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                                            </button>
                                        </div>

                                        <p class="text-center small mt-4">
                                            Sudah punya akun?
                                            <a href="{{ url('/login/pelanggan') }}"
                                                class="fw-semibold text-decoration-none">
                                                Login di sini
                                            </a>
                                        </p>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
