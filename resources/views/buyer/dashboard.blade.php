<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembeli - Electra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #101010;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #171717;
            border-bottom: 1px solid #333;
        }

        .brand {
            color: #d4af37;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .nav-link {
            color: #ddd;
        }

        .nav-link:hover {
            color: #d4af37;
        }

        .dashboard {
            padding: 55px 0;
            min-height: 75vh;
        }

        .welcome {
            margin-bottom: 35px;
        }

        .welcome h2 {
            font-weight: 700;
        }

        .welcome p {
            color: #aaa;
        }

        .dashboard-card {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
        }

        .dashboard-card i {
            color: #d4af37;
            font-size: 32px;
        }

        .dashboard-card h3 {
            margin-top: 15px;
            font-weight: 700;
        }

        .dashboard-card p {
            color: #aaa;
            margin-bottom: 0;
        }

        .btn-gold {
            background: #d4af37;
            color: #111;
            font-weight: 700;
            border: none;
        }

        .btn-gold:hover {
            background: #bd9828;
            color: #111;
        }

        .btn-outline-gold {
            border: 1px solid #d4af37;
            color: #d4af37;
        }

        .btn-outline-gold:hover {
            background: #d4af37;
            color: #111;
        }

        .order-card {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
        }

        footer {
            border-top: 1px solid #333;
            color: #aaa;
            padding: 25px 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand brand" href="{{ route('buyer.dashboard') }}">
                <i class="bi bi-lightning-charge-fill"></i> ELECTRA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <a class="nav-link" href="{{ route('products.index') }}">Katalog</a>
                    <a class="nav-link" href="{{ route('buyer.cart') }}">Keranjang</a>
                    <a class="nav-link" href="{{ route('buyer.orders') }}">Pesanan Saya</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-gold btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">

            <div class="welcome">
                <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
                <p>Selamat berbelanja di Electra. Temukan produk elektronik favoritmu.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <i class="bi bi-receipt"></i>
                        <h3>{{ $totalOrders ?? 0 }}</h3>
                        <p>Total Pesanan</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <i class="bi bi-cart3"></i>
                        <h3>{{ $totalCartItems ?? 0 }}</h3>
                        <p>Produk di Keranjang</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <i class="bi bi-person-circle"></i>
                        <h3>Pembeli</h3>
                        <p>Akun pelanggan Electra</p>
                    </div>
                </div>

            </div>

            <div class="row mt-4 g-4">

                <div class="col-md-6">
                    <div class="order-card h-100">
                        <h5>Mulai Berbelanja</h5>
                        <p class="text-secondary">
                            Temukan berbagai produk elektronik yang tersedia di Electra.
                        </p>

                        <a href="{{ route('products.index') }}" class="btn btn-gold">
                            <i class="bi bi-shop"></i> Lihat Katalog
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="order-card h-100">
                        <h5>Keranjang Belanja</h5>
                        <p class="text-secondary">
                            Periksa produk yang sudah kamu tambahkan ke keranjang.
                        </p>

                        <a href="{{ route('buyer.cart') }}" class="btn btn-outline-gold">
                            <i class="bi bi-cart3"></i> Buka Keranjang
                        </a>
                    </div>
                </div>

            </div>

            <div class="order-card mt-4">
                <h5 class="mb-3">Pesanan Terbaru</h5>

                @forelse($latestOrders ?? [] as $order)
                    <div class="d-flex justify-content-between align-items-center border-bottom border-secondary py-3">
                        <div>
                            <strong>{{ $order->order_number }}</strong>
                            <div class="text-secondary small">
                                {{ $order->created_at->format('d M Y') }}
                            </div>
                        </div>

                        <span class="badge bg-warning text-dark">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">
                        Belum ada pesanan.
                    </p>
                @endforelse
            </div>

        </div>
    </section>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} ELECTRA. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
