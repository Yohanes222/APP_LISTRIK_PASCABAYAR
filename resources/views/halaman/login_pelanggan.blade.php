<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan | Pembayaran Listrik</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
        }

        .login-card {
            border-radius: 16px;
            overflow: hidden;
            animation: fadeSlide 0.6s ease-out;
        }

        .login-left {
            background: linear-gradient(180deg, #0d6efd, #0a58ca);
            color: white;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .shake {
            animation: shake 0.4s;
        }

        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            50% { transform: translateX(6px); }
            75% { transform: translateX(-6px); }
            100% { transform: translateX(0); }
        }
    </style>
</head>
<body>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="row shadow-lg login-card bg-white w-100" style="max-width: 900px;">

        <!-- KIRI -->
        <div class="col-md-5 login-left d-none d-md-flex flex-column justify-content-center align-items-center p-4 text-center">
            <span class="text-primary" style="font-size: 4rem;">⚡</span>
            <h3 class="fw-bold">ListrikPay</h3>
            <p class="small mt-2">
                Bayar listrik lebih cepat,<br>
                aman & terpercaya
            </p>
        </div>

        <!-- KANAN -->
        <div class="col-md-7 p-5">

            <!-- ALERT SUCCESS -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ALERT ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shake" role="alert">
                    <strong>Login gagal!</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <h4 class="fw-bold mb-2">Masuk Akun</h4>
            <p class="text-muted mb-4">Silakan login untuk melanjutkan</p>

            <form action="{{ url('/login/pelanggan') }}" method="POST">
                @csrf

                <!-- USERNAME -->
                <div class="mb-3">
                    <input
                        type="text"
                        name="username"
                        class="form-control form-control-lg @error('username') is-invalid @enderror"
                        placeholder="Username"
                        value="{{ old('username') }}"
                    >
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <input
                        type="password"
                        name="password"
                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                        placeholder="Password"
                    >
                </div>

                <!-- BUTTON -->
                <button class="btn btn-primary btn-lg w-100 mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>

                <!-- REGISTER -->
                <p class="text-center small">
                    Belum punya akun?
                    <a href="{{ url('/daftar') }}" class="fw-semibold text-decoration-none">Daftar</a>
                </p>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
