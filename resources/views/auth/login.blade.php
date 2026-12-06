
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Futsal Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f0fdf4;
            font-family: Arial, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-card {
            width: 100%;
            max-width: 950px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,.10);
        }

        .login-banner {
            background: linear-gradient(
                rgba(20,83,45,.65),
                rgba(20,83,45,.85)
            ), url('/images/lapangan-a.png') center/cover;
            min-height: 550px;
            color: white;
            display: flex;
            align-items: end;
            padding: 40px;
        }

        .login-form {
            padding: 45px 35px;
        }

        .form-control {
            padding: 13px;
            border-radius: 10px;
        }

        .btn-login {
            background: #15803d;
            color: white;
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #14532d;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="row g-0">

            <div class="col-md-6 d-none d-md-block">

                <div class="login-banner">
                    <div>
                        <h1 class="fw-bold">FUTSAL BOOKING</h1>

                        <p>
                            Booking lapangan futsal lebih mudah,
                            cepat, dan praktis.
                        </p>
                    </div>
                </div>

            </div>

            <div class="col-md-6">

                <div class="login-form">

                    <h2 class="fw-bold text-success">
                        Selamat Datang!
                    </h2>

                    <p class="text-muted">
                        Silakan login ke akun Anda.
                    </p>

                    @if(session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            Email atau password tidak sesuai.
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                        <button type="submit" class="btn btn-login">
                            Login Sekarang
                        </button>

                    </form>

                    <div class="text-center mt-4">

                        <p class="text-muted">
                            Belum punya akun?
                            <a href="{{ route('register') }}"
                               class="text-success fw-bold">
                                Daftar Sekarang
                            </a>
                        </p>

                        <a href="/" class="text-muted">
                            ← Kembali ke Beranda
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
