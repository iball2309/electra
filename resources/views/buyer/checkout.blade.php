<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Electra</title>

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

        .checkout-section {
            padding: 55px 0;
            min-height: 75vh;
        }

        .checkout-card {
            background: var(--card);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 28px;
        }

        .form-control,
        .form-select {
            background: #111;
            color: white;
            border: 1px solid #555;
        }

        .form-control:focus,
        .form-select:focus {
            background: #111;
            color: white;
            border-color: var(--gold);
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #777;
        }

        .form-select option {
            background: #111;
            color: white;
        }

        .form-label {
            color: #ddd;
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

        .product-row {
            border-bottom: 1px solid #393939;
            padding: 15px 0;
        }

        .product-row:last-child {
            border-bottom: none;
        }

        .product-price,
        .total-price {
            color: var(--gold);
            font-weight: 700;
        }

        .total-price {
            font-size: 23px;
        }

        .text-muted-custom {
            color: var(--muted);
        }

        footer {
            border-top: 1px solid #333;
            color: var(--muted);
            padding: 25px 0;
            text-align: center;
        }

        @media(max-width: 576px) {
            .checkout-card {
                padding: 20px;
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

            <div class="navbar-nav ms-auto flex-row gap-3">
                <a class="nav-link" href="{{ route('products.index') }}">Katalog</a>
                <a class="nav-link" href="{{ route('buyer.cart') }}">Keranjang</a>
            </div>
        </div>
    </nav>

    <section class="checkout-section">
        <div class="container">

            <div class="mb-4">
                <h2 class="fw-bold">Checkout</h2>
                <p class="text-muted-custom">
                    Lengkapi informasi pengiriman untuk menyelesaikan pesanan.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buyer.checkout.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    <div class="col-lg-7">
                        <div class="checkout-card">

                            <h5 class="mb-4">
                                <i class="bi bi-geo-alt text-warning"></i>
                                Informasi Pengiriman
                            </h5>

                            <div class="mb-4">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                            </div>

                            <div class="mb-4">
                                <label for="shipping_address" class="form-label">
                                    Alamat Lengkap
                                </label>

                                <textarea name="shipping_address" id="shipping_address" rows="4" class="form-control"
                                    placeholder="Masukkan alamat lengkap, nama jalan, nomor rumah, kecamatan, kota, dan kode pos" required>{{ old('shipping_address') }}</textarea>
                            </div>

                            <h5 class="mb-4">
                                <i class="bi bi-credit-card text-warning"></i>
                                Metode Pembayaran
                            </h5>

                            <div class="mb-3">
                                <label for="payment_method" class="form-label">
                                    Pilih Metode Pembayaran
                                </label>

                                <select name="payment_method" id="payment_method" class="form-select" required>
                                    <option value="">-- Pilih Pembayaran --</option>

                                    <option value="transfer_bank"
                                        {{ old('payment_method') == 'transfer_bank' ? 'selected' : '' }}>
                                        Transfer Bank
                                    </option>

                                    <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>
                                        Cash on Delivery (COD)
                                    </option>
                                </select>
                            </div>

                            <div class="alert alert-warning mt-4 mb-0">
                                <i class="bi bi-info-circle"></i>
                                Saat ini metode pembayaran masih berupa simulasi.
                                Belum terhubung dengan payment gateway.
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="checkout-card">

                            <h5 class="mb-4">Ringkasan Pesanan</h5>

                            @foreach ($cart->items as $item)
                                @if ($item->product)
                                    <div class="product-row d-flex justify-content-between gap-3">
                                        <div>
                                            <strong>{{ $item->product->name }}</strong>
                                            <div class="small text-muted-custom">
                                                {{ $item->quantity }} x
                                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="product-price text-nowrap">
                                            Rp
                                            {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                            <hr class="border-secondary">

                            <div class="d-flex justify-content-between align-items-center">
                                <span>Total Pembayaran</span>

                                <span class="total-price">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <button type="submit" class="btn btn-gold w-100 py-3 mt-4">
                                <i class="bi bi-bag-check"></i>
                                Buat Pesanan Sekarang
                            </button>

                            <a href="{{ route('buyer.cart') }}" class="btn btn-outline-secondary w-100 mt-3">
                                Kembali ke Keranjang
                            </a>

                        </div>
                    </div>

                </div>
            </form>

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
