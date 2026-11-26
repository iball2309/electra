<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Saya - Electra</title>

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

        .page-section {
            padding: 45px 0;
            min-height: 75vh;
        }

        .content-card {
            background: var(--card);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
        }

        .page-subtitle {
            color: var(--muted);
        }

        .btn-gold {
            background: var(--gold);
            color: #111;
            border: none;
            font-weight: 700;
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
            white-space: nowrap;
        }

        .product-image {
            width: 70px;
            height: 70px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 5px;
            flex-shrink: 0;
        }

        .product-name {
            font-weight: 700;
        }

        .product-description {
            color: var(--muted);
            font-size: 12px;
        }

        .price {
            color: var(--gold);
            font-weight: 700;
            white-space: nowrap;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            background: #1c1c1c;
            color: var(--gold);
            border-color: #444;
        }

        .pagination .active .page-link {
            background: var(--gold);
            border-color: var(--gold);
            color: #111;
        }

        .pagination .disabled .page-link {
            background: #171717;
            color: #777;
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

                    <a class="nav-link" href="{{ route('seller.dashboard') }}">Dashboard</a>

                    <a class="nav-link active" href="{{ route('seller.products') }}">Produk Saya</a>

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

    <!-- Konten Produk -->
    <section class="page-section">
        <div class="container">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h2 class="fw-bold mb-1">Produk Saya</h2>

                    <p class="page-subtitle mb-0">
                        Kelola seluruh produk yang kamu jual di Electra.
                    </p>
                </div>

                <a href="{{ route('seller.products.manage.create') }}" class="btn btn-gold px-4 py-2">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </a>

            </div>

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Daftar Produk -->
            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Daftar Produk</h5>

                    <span class="badge bg-secondary">
                        {{ $products->total() }} Produk
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($products as $product)
                                <tr>

                                    <td>
                                        {{ $products->firstItem() + $loop->index }}
                                    </td>

                                    <!-- Informasi Produk -->
                                    <td>
                                        <div class="d-flex align-items-center gap-3">

                                            @php
                                                $imageUrl = null;

                                                if ($product->image) {
                                                    $imageUrl = filter_var($product->image, FILTER_VALIDATE_URL)
                                                        ? $product->image
                                                        : asset('storage/' . ltrim($product->image, '/'));
                                                }
                                            @endphp

                                            <!-- Gambar Produk -->
                                            <div class="position-relative">

                                                @if ($imageUrl)
                                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                                                        class="product-image" loading="lazy"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                                    <div class="product-image align-items-center justify-content-center"
                                                        style="display:none;">
                                                        <i class="bi bi-image text-secondary fs-3"></i>
                                                    </div>
                                                @else
                                                    <div
                                                        class="product-image d-flex align-items-center justify-content-center">
                                                        <i class="bi bi-image text-secondary fs-3"></i>
                                                    </div>
                                                @endif

                                            </div>

                                            <!-- Nama dan Deskripsi -->
                                            <div>
                                                <div class="product-name">
                                                    {{ $product->name }}
                                                </div>

                                                <div class="product-description">
                                                    {{ Str::limit($product->description, 45) }}
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    <!-- Kategori -->
                                    <td>
                                        {{ $product->category->name ?? '-' }}
                                    </td>

                                    <!-- Harga -->
                                    <td class="price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <!-- Stok -->
                                    <td>

                                        @if ($product->stock > 5)
                                            <span class="badge bg-success">
                                                {{ $product->stock }}
                                            </span>
                                        @elseif ($product->stock > 0)
                                            <span class="badge bg-warning text-dark">
                                                {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Habis
                                            </span>
                                        @endif

                                    </td>

                                    <!-- Aksi -->
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{ route('seller.products.manage.edit', $product->id) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit Produk">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                            <form action="{{ route('seller.products.manage.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    title="Hapus Produk">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-5">

                                        <i class="bi bi-box-seam fs-1 text-secondary"></i>

                                        <h5 class="mt-3">Belum Ada Produk</h5>

                                        <p class="text-secondary">
                                            Kamu belum menambahkan produk ke toko.
                                        </p>

                                        <a href="{{ route('seller.products.manage.create') }}" class="btn btn-gold">
                                            Tambah Produk Pertama
                                        </a>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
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
