
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Futsal Booking')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f7f5;
        }

        .navbar {
            background: #166534;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            color: #bbf7d0 !important;
        }

        .main-content {
            min-height: 75vh;
        }

        footer {
            background: #14532d;
            color: white;
            padding: 20px;
            text-align: center;
        }
        /* TOMBOL WHATSAPP */
.whatsapp-float {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 9999;

    display: flex;
    align-items: center;
    gap: 10px;

    background: #25D366;
    color: white;

    padding: 13px 20px;
    border-radius: 50px;

    text-decoration: none;
    font-weight: bold;

    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.whatsapp-float:hover {
    background: #128C7E;
    color: white;
    transform: translateY(-4px);
}

.whatsapp-icon {
    font-size: 23px;
}

@media (max-width: 576px) {
    .whatsapp-float {
        bottom: 15px;
        right: 15px;
        padding: 12px 16px;
        font-size: 13px;
    }
}
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR UTAMA -->
    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="{{ route('fields.index') }}">
                ⚽ FUTSAL BOOKING
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <div class="navbar-nav ms-auto align-items-lg-center">

                    <a class="nav-link px-3"
                       href="{{ route('fields.index') }}">
                        Beranda
                    </a>

                    <a class="nav-link px-3"
                       href="{{ route('fields.index') }}#lapangan">
                        Lapangan
                    </a>

                    @auth

                        <!-- JIKA SUDAH LOGIN -->

                        <div class="nav-item dropdown">

                            <a class="nav-link dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown">

                                {{ auth()->user()->name }}

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li class="dropdown-header">

                                    <strong>
                                        {{ auth()->user()->name }}
                                    </strong>

                                    <br>

                                    <small>
                                        {{ auth()->user()->email }}
                                    </small>

                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                               
@if(auth()->user()->role === 'admin')

<li>
    <a class="dropdown-item"
       href="{{ route('admin.dashboard') }}">
        Dashboard Admin
    </a>
</li>

<li>
    <a class="dropdown-item"
       href="{{ route('admin.bookings.index') }}">
        Kelola Booking
    </a>
</li>

<li>
    <a class="dropdown-item"
       href="{{ route('admin.payments.index') }}">
        Kelola Pembayaran
    </a>
</li>

@else

<li>
    <a class="dropdown-item"
       href="{{ route('booking.history') }}">
        Riwayat Booking
    </a>
</li>

@endif

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>

                                    <form action="{{ route('logout') }}"
                                          method="POST">

                                        @csrf

                                        <button type="submit"
                                                class="dropdown-item text-danger">
                                            Logout
                                        </button>

                                    </form>

                                </li>

                            </ul>

                        </div>

                    @else

                        <!-- JIKA BELUM LOGIN -->

                        <a class="nav-link px-3"
                           href="{{ route('login') }}">
                            Login
                        </a>

                        <a class="btn btn-light text-success fw-bold ms-lg-2"
                           href="{{ route('register') }}">
                            Daftar
                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </nav>

    <!-- KONTEN HALAMAN -->
    <main class="container py-4 main-content">

    @yield('content')

</main>
    <!-- FOOTER -->
    <footer>
        <p class="mb-0">
            © 2026 Futsal Booking. All Rights Reserved.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
<!-- TOMBOL WHATSAPP -->
<a
    href="https://wa.me/6285882200271?text=Halo%20Admin%20Futsal,%20saya%20ingin%20bertanya%20tentang%20pemesanan%20lapangan."
    class="whatsapp-float"
    target="_blank"
    rel="noopener noreferrer">

    <span class="whatsapp-icon">☏</span>

    <span>Hubungi WhatsApp</span>

</a>
    @stack('scripts')

</body>
</html>

