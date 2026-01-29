<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pembayaran Listrik Pascabayar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">

</head>

<body>

    <div class="container">
        <div class="row login-card shadow-lg bg-white mx-auto">

            <!-- KIRI -->
            <div class="col-md-5 login-left d-none d-md-flex flex-column justify-content-center align-items-center text-center p-4">
                <span class="fs-2 text-primary">⚡</span>
                <h3 class="fw-bold mb-2">BayarListrik</h3>
                <p class="small opacity-75">
                    Bayar listrik lebih cepat,<br>
                    aman & terpercaya
                </p>
            </div>

            <!-- KANAN -->
            <div class="col-md-7 login-right text-center">
                <h4 class="fw-bold mb-2">Aplikasi Pembayaran Listrik</h4>
                <p class="text-muted mb-4">
                    Silakan pilih jenis akun untuk masuk
                </p>

                <div class="d-grid gap-3">
                    <a href="{{ route('login.pelanggan') }}"
                       class="btn btn-success btn-login-option">
                        <i class="fas fa-user me-2"></i>
                        Login Sebagai Pelanggan
                    </a>

                    <a href="{{ route('login') }}"
                       class="btn btn-primary btn-login-option">
                        <i class="fas fa-user-shield me-2"></i>
                        Login Sebagai Admin
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
