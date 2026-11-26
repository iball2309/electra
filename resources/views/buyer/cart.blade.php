<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Electra</title>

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

        .nav-link:hover {
            color: var(--gold);
        }

        .page-section {
            padding: 55px 0;
            min-height: 75vh;
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
        }

        .cart-card,
        .summary-card {
            background: var(--card);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
        }

        .cart-item {
            border-bottom: 1px solid #393939;
            padding: 20px 0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 100px;
            height: 100px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 8px;
        }

        .product-name {
            font-weight: 700;
        }

        .product-price {
            color: var(--gold);
            font-weight: 700;
        }

        .quantity-input {
            max-width: 90px;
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

        .summary-total {
            color: var(--gold);
            font-size: 24px;
            font-weight: 700;
        }

        .empty-cart {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-cart i {
            font-size: 65px;
            color: var(--gold);
        }

        footer {
            border-top: 1px solid #333;
            color: var(--muted);
            padding: 25px 0;
            text-align: center;
        }

        @media (max-width: 576px) {
            .product-image {
                width: 75px;
                height: 75px;
            }

            .cart-card,
            .summary-card {
                padding: 17px;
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
                    <a class="nav-link active" href="{{ route('buyer.cart') }}">Keranjang</a>
                    <a class="nav-link" href="{{ route('buyer.dashboard') }}">Dashboard</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-gold btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <section class="page-section">
        <div class="container">

            <div class="mb-4">
                <h2 class="page-title">Keranjang Belanja</h2>
                <p class="subtitle">Periksa kembali produk yang ingin kamu beli.</p>
            </div>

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

            @if ($cart->items->count() > 0)

                <div class="row g-4">

                    <div class="col-lg-8">
                        <div class="cart-card">

                            @foreach ($cart->items as $item)
                                <div class="cart-item">
                                    <div class="row align-items-center g-3">

                                        <div class="col-auto">
                                            @if ($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                    alt="{{ $item->product->name }}" class="product-image">
                                            @else
                                                <div
                                                    class="product-image d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image text-dark fs-2"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col">
                                            @if ($item->product)
                                                <div class="product-name">
                                                    {{ $item->product->name }}
                                                </div>

                                                <div class="product-price mt-1">
                                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                                </div>

                                                <small class="text-secondary">
                                                    Stok: {{ $item->product->stock }}
                                                </small>
                                            @else
                                                <div class="text-danger">
                                                    Produk sudah tidak tersedia.
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12 col-md-auto">
                                            @if ($item->product)
                                                <form action="{{ route('buyer.cart.update', $item->id) }}"
                                                    method="POST" class="d-flex gap-2 align-items-center">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="number" name="quantity"
                                                        class="form-control quantity-input"
                                                        value="{{ $item->quantity }}" min="1"
                                                        max="{{ $item->product->stock }}" required>

                                                    <button type="submit" class="btn btn-outline-gold btn-sm">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        <div class="col-12 col-md-auto text-md-end">
                                            @if ($item->product)
                                                <div class="product-price mb-2">
                                                    Rp
                                                    {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                                </div>
                                            @endif

                                            <form action="{{ route('buyer.cart.remove', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="summary-card">

                            <h5 class="mb-4">Ringkasan Belanja</h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-secondary">Total Produk</span>
                                <span>{{ $cart->items->sum('quantity') }} item</span>
                            </div>

                            <hr class="border-secondary">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span>Total Harga</span>
                                <span class="summary-total">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('buyer.checkout') }}" class="btn btn-gold w-100 py-3">
                                Lanjut ke Checkout
                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <a href="{{ route('products.index') }}" class="btn btn-outline-gold w-100 mt-3">
                                Lanjut Belanja
                            </a>

                        </div>
                    </div>

                </div>
            @else
                <div class="cart-card empty-cart">
                    <i class="bi bi-cart-x"></i>

                    <h4 class="mt-3">Keranjang Masih Kosong</h4>

                    <p class="subtitle">
                        Kamu belum menambahkan produk ke keranjang.
                    </p>

                    <a href="{{ route('products.index') }}" class="btn btn-gold mt-3 px-4 py-2">
                        Mulai Belanja
                    </a>
                </div>

            @endif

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
