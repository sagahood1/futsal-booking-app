
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar - Futsal Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f0fdf4;
            font-family: Arial, sans-serif;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 520px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,.10);
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-register {
            background: #15803d;
            color: white;
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-register:hover {
            background: #14532d;
            color: white;
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-card">

        <h2 class="fw-bold text-success text-center">
            Buat Akun Baru
        </h2>

        <p class="text-muted text-center mb-4">
            Daftar untuk mulai booking lapangan futsal.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                >
            </div>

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
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Buat password"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-register">
                Daftar Sekarang
            </button>

        </form>

        <div class="text-center mt-4">

            <p class="text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="text-success fw-bold">
                    Login
                </a>
            </p>

            <a href="/" class="text-muted">
                ← Kembali ke Beranda
            </a>

        </div>

    </div>

</div>

</body>
</html>
        