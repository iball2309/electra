<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Electra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --gold: #d4af37;
            --dark: #101010;
            --card: #1c1c1c;
            --muted: #a5a5a5;
        }

        body {
            background: var(--dark);
            color: #fff;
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

        .nav-link:hover {
            color: var(--gold);
        }

        .product-section {
            padding: 65px 0;
        }

        .product-image {
            width: 100%;
            height: 470px;
            object-fit: contain;
            background: #fff;
            border-radius: 14px;
            padding: 25px;
        }

        .product-info {
            background: var(--card);
            border: 1px solid #333;
            border-radius: 14px;
            padding: 35px;
        }

        .category {
            color: var(--gold);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-title {
            font-size: 32px;
            font-weight: 700;
            margin: 12px 0;
        }

        .product-price {
            color: var(--gold);
            font-size: 30px;
            font-weight: 700;
            margin: 20px 0;
        }

        .description {
            color: #bbb;
            line-height: 1.8;
        }

        .stock-info {
            color: #ccc;
            margin: 20px 0;
        }

        .btn-gold {
            background: var(--gold);
            color: #111;
            font-weight: 700;
            border: none;
            padding: 12px 22px;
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

        .quantity-input {
            max-width: 110px;
            background: #111;
            color: white;
            border: 1px solid #555;
        }

        .quantity-input:focus {
            background: #111;
            color: white;
            border-color: var(--gold);
            box-shadow: none;
        }

        footer {
            border-top: 1px solid #333;
            color: var(--muted);
            padding: 25px 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .product-image {
                height: 320px;
                margin-bottom: 25px;
            }

            .product-info {
                padding: 24px;
            }

            .product-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand brand" href="{{ route('products.index') }}">
                <i class="bi bi-lightning-charge-fill"></i> ELECTRA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <a class="nav-link" href="{{ route('products.index') }}">Katalog</a>

                    @auth
                        @if (auth()->user()->role === 'pembeli')
                            <a class="nav-link" href="{{ route('buyer.cart') }}">
                                <i class="bi bi-cart3"></i> Keranjang
                            </a>
                            <a class="nav-link" href="{{ route('buyer.dashboard') }}">Dashboard</a>
                        @elseif(auth()->user()->role === 'penjual')
                            <a class="nav-link" href="{{ route('seller.dashboard') }}">Dashboard Penjual</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-gold btn-sm">Logout</button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-gold btn-sm" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <section class="product-section">
        <div class="container">

            <a href="{{ route('products.index') }}" class="btn btn-outline-gold mb-4">
                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
            </a>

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
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4 align-items-start">

                <div class="col-lg-6">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="product-image">
                    @else
                        <div class="product-image d-flex align-items-center justify-content-center">
                            <i class="bi bi-image text-dark" style="font-size: 100px;"></i>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6">
                    <div class="product-info">

                        <div class="category">
                            {{ $product->category->name ?? 'Tanpa Kategori' }}
                        </div>

                        <h1 class="product-title">{{ $product->name }}</h1>

                        <div class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <hr class="border-secondary">

                        <h5>Deskripsi Produk</h5>

                        <p class="description">
                            {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
                        </p>

                        <div class="stock-info">
                            <p class="mb-2">
                                <i class="bi bi-box-seam"></i>
                                Stok tersedia:
                                <strong>{{ $product->stock }}</strong>
                            </p>

                            <p class="mb-0">
                                <i class="bi bi-shop"></i>
                                Penjual:
                                <strong>{{ $product->user->name ?? 'Penjual' }}</strong>
                            </p>
                        </div>

                        <hr class="border-secondary">

                        @if ($product->stock > 0)

                            @auth
                                @if (auth()->user()->role === 'pembeli')
                                    <form action="{{ route('buyer.cart.add', $product->id) }}" method="POST">
                                        @csrf

                                        <label for="quantity" class="form-label">
                                            Jumlah pembelian
                                        </label>

                                        <div class="d-flex gap-3 align-items-center flex-wrap">
                                            <input type="number" name="quantity" id="quantity"
                                                class="form-control quantity-input" value="1" min="1"
                                                max="{{ $product->stock }}" required>

                                            <button type="submit" class="btn btn-gold">
                                                <i class="bi bi-cart-plus"></i>
                                                Tambah ke Keranjang
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-info mb-0">
                                        Akun penjual tidak dapat melakukan pembelian.
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-gold">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Login untuk Membeli
                                </a>
                            @endauth
                        @else
                            <button class="btn btn-secondary" disabled>
                                <i class="bi bi-x-circle"></i>
                                Stok Habis
                            </button>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} ELECTRA. All Rights Reserved.
            {{-- apakek --}}
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
