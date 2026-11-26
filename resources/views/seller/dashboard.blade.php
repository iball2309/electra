<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - Electra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --gold: #d4af37;
            --dark: #101010;
            --card: #1c1c1c;
            --muted: #aaa;
        }

        body {
            background: var(--dark);
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #171717;
            border-bottom: 1px solid #333;
        }

        .brand {
            color: var(--gold);
            font-weight: 800;
            letter-spacing: 2px;
        }

        .nav-link {
            color: #ddd;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--gold);
        }

        .dashboard {
            padding: 45px 0;
            min-height: 75vh;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome p,
        .stat-label {
            color: var(--muted);
        }

        .stat-card,
        .content-card {
            background: var(--card);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
        }

        .stat-icon {
            color: var(--gold);
            font-size: 32px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 700;
            margin-top: 12px;
        }

        .btn-gold {
            background: var(--gold);
            color: #111;
            font-weight: 700;
            border: none;
        }

        .btn-gold:hover {
            background: #bd9828;
            color: #111;
        }

        .btn-outline-gold {
            border: 1px solid var(--gold);
            color: var(--gold);
        }

        .btn-outline-gold:hover {
            background: var(--gold);
            color: #111;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: white;
            --bs-table-border-color: #393939;
            vertical-align: middle;
        }

        .table thead th {
            color: var(--gold);
            font-weight: 600;
            white-space: nowrap;
        }

        .product-image {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: white;
            border-radius: 6px;
            padding: 4px;
            flex-shrink: 0;
        }

        footer {
            border-top: 1px solid #333;
            color: var(--muted);
            padding: 25px 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand brand" href="{{ route('seller.dashboard') }}">
                <i class="bi bi-lightning-charge-fill"></i> ELECTRA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <a class="nav-link active" href="{{ route('seller.dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('seller.products') }}">Produk Saya</a>
                    <a class="nav-link" href="{{ route('seller.categories.index') }}">Kategori</a>
                    <a class="nav-link" href="{{ route('seller.orders.index') }}">Pesanan</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-gold btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <section class="dashboard">
        <div class="container">

            <!-- Welcome -->
            <div class="welcome">
                <h2 class="fw-bold">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h2>

                <p>
                    Kelola produk dan pantau aktivitas toko Electra kamu.
                </p>
            </div>

            <!-- Statistik -->
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-box-seam stat-icon"></i>

                        <div class="stat-number">
                            {{ $totalProducts ?? 0 }}
                        </div>

                        <div class="stat-label">Total Produk</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-boxes stat-icon"></i>

                        <div class="stat-number">
                            {{ number_format($totalStock ?? 0) }}
                        </div>

                        <div class="stat-label">Total Stok Produk</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-receipt stat-icon"></i>

                        <div class="stat-number">
                            {{ $totalOrders ?? 0 }}
                        </div>

                        <div class="stat-label">Total Pesanan</div>
                    </div>
                </div>

            </div>

            <!-- Menu Pengelolaan -->
            <div class="row g-4 mt-2">

                <div class="col-md-4">
                    <div class="content-card">
                        <i class="bi bi-plus-circle fs-2 text-warning"></i>

                        <h5 class="mt-3">Tambah Produk</h5>

                        <p class="text-secondary">
                            Tambahkan produk elektronik baru ke katalog Electra.
                        </p>

                        <a href="{{ route('seller.products.manage.create') }}" class="btn btn-gold">
                            Tambah Produk
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="content-card">
                        <i class="bi bi-tags fs-2 text-warning"></i>

                        <h5 class="mt-3">Kelola Kategori</h5>

                        <p class="text-secondary">
                            Atur kategori untuk mengelompokkan produk toko.
                        </p>

                        <a href="{{ route('seller.categories.index') }}" class="btn btn-outline-gold">
                            Kelola Kategori
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="content-card">
                        <i class="bi bi-cart-check fs-2 text-warning"></i>

                        <h5 class="mt-3">Pesanan Masuk</h5>

                        <p class="text-secondary">
                            Lihat pesanan pembeli dan perbarui statusnya.
                        </p>

                        <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-gold">
                            Lihat Pesanan
                        </a>
                    </div>
                </div>

            </div>

            <!-- Produk Terbaru -->
            <div class="content-card mt-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                    <h5 class="mb-0">Produk Terbaru</h5>

                    <a href="{{ route('seller.products') }}" class="btn btn-outline-gold btn-sm">
                        Lihat Semua Produk
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse(($latestProducts ?? collect()) as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            @php
                                                $imageUrl = null;

                                                if ($product->image) {
                                                    $imageUrl = filter_var($product->image, FILTER_VALIDATE_URL)
                                                        ? $product->image
                                                        : asset('storage/' . ltrim($product->image, '/'));
                                                }
                                            @endphp

                                            @if ($imageUrl)
                                                <img src="{{ $imageUrl }}" class="product-image"
                                                    alt="{{ $product->name }}" loading="lazy"
                                                    onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                            @else
                                                <div
                                                    class="product-image d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image text-secondary"></i>
                                                </div>
                                            @endif

                                            <span>{{ $product->name }}</span>

                                        </div>
                                    </td>

                                    <td>
                                        {{ $product->category->name ?? '-' }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ number_format($product->stock) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Belum ada produk. Silakan tambahkan produk pertama kamu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            &copy; {{ date('Y') }} ELECTRA. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
