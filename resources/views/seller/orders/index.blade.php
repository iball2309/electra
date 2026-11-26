<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pesanan | Electra</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #0b0b0d;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: #111113;
            border-bottom: 1px solid #292929;
            padding: 18px 30px;
        }

        .brand {
            color: #d6b45a;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .brand:hover {
            color: #e5c36a;
        }

        /* MAIN CONTENT */
        .main-content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .gold {
            color: #d6b45a;
        }

        .muted {
            color: #999;
        }

        /* PAGE HEADER */
        .page-title {
            font-weight: 700;
        }

        /* ORDER CARD */
        .order-card {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 20px;
            transition: .2s ease;
        }

        .order-card:hover {
            border-color: #66552f;
        }

        .order-header {
            border-bottom: 1px solid #303030;
            padding-bottom: 17px;
            margin-bottom: 20px;
        }

        .order-number {
            color: #d6b45a;
            font-weight: 700;
            font-size: 16px;
        }

        /* PRODUCT */
        .product-item {
            background: #202023;
            border: 1px solid #303030;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .product-name {
            color: #f5f5f5;
            font-weight: 600;
        }

        .product-price {
            color: #d6b45a;
            font-weight: 600;
            white-space: nowrap;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-menunggu {
            background: #40351c;
            color: #e5c36a;
        }

        .status-diproses {
            background: #1e344b;
            color: #8dc5ff;
        }

        .status-dikirim {
            background: #273d30;
            color: #8cdda7;
        }

        .status-selesai {
            background: #244234;
            color: #9be6b3;
        }

        .status-dibatalkan {
            background: #482626;
            color: #ff9999;
        }

        /* TOTAL */
        .total-label {
            font-size: 13px;
            color: #999;
            margin-bottom: 5px;
        }

        .total-price {
            color: #d6b45a;
            font-size: 20px;
            font-weight: 700;
        }

        /* BUTTON */
        .btn-gold {
            background: #c5a34e;
            color: #111;
            border: 1px solid #c5a34e;
            font-weight: 700;
            transition: .2s ease;
        }

        .btn-gold:hover {
            background: #dfbd69;
            border-color: #dfbd69;
            color: #111;
        }

        .btn-outline-warning {
            color: #d6b45a;
            border-color: #d6b45a;
        }

        .btn-outline-warning:hover {
            background: #d6b45a;
            border-color: #d6b45a;
            color: #111;
        }

        /* EMPTY STATE */
        .empty-state {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 55px;
            color: #d6b45a;
        }

        /* PAGINATION */
        .pagination {
            --bs-pagination-bg: #202023;
            --bs-pagination-color: #ddd;
            --bs-pagination-border-color: #383838;
            --bs-pagination-hover-bg: #332b19;
            --bs-pagination-hover-color: #e4c46d;
            --bs-pagination-hover-border-color: #d6b45a;
            --bs-pagination-active-bg: #c5a34e;
            --bs-pagination-active-color: #111;
            --bs-pagination-active-border-color: #c5a34e;
            --bs-pagination-disabled-bg: #151517;
            --bs-pagination-disabled-color: #666;
        }

        hr {
            border-color: #383838;
            opacity: 1;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .main-content {
                padding: 0 12px;
                margin: 25px auto;
            }

            .navbar {
                padding: 16px;
            }

            .brand {
                font-size: 21px;
            }

            .order-card {
                padding: 17px;
            }

            .order-header {
                align-items: flex-start !important;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container-fluid">

            <a href="{{ route('buyer.dashboard') }}" class="text-decoration-none brand">
                ELECTRA.
            </a>

            <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-shop me-1"></i>
                Katalog
            </a>

        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- PAGE HEADER -->
        <div class="mb-4">
            <h3 class="page-title">
                Riwayat <span class="gold">Pesanan</span>
            </h3>

            <p class="muted mb-0">
                Pantau seluruh transaksi pembelian Anda.
            </p>
        </div>


        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        <!-- ORDER LIST -->
        @forelse ($orders as $order)

            <section class="order-card">

                <!-- ORDER HEADER -->
                <div class="order-header d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <div class="order-number">
                            <i class="bi bi-receipt me-1"></i>
                            {{ $order->order_number }}
                        </div>

                        <small class="muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>

                    <div>
                        <span class="status status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                </div>


                <!-- PRODUCT LIST -->
                <div class="mb-3">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-box-seam gold me-2"></i>
                        Produk Pesanan
                    </h6>

                    @foreach ($order->items as $item)
                        <div class="product-item d-flex justify-content-between align-items-center gap-3">

                            <div>
                                <div class="product-name mb-1">
                                    {{ $item->product_name }}
                                </div>

                                <small class="muted">
                                    {{ $item->quantity }} ×
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </small>
                            </div>

                            <div class="product-price">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>

                        </div>
                    @endforeach

                </div>


                <hr class="my-3">


                <!-- ORDER FOOTER -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <div class="total-label">
                            Total Pembayaran
                        </div>

                        <div class="total-price">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <a href="{{ route('buyer.orders.show', $order->id) }}" class="btn btn-outline-warning btn-sm px-3">

                        <i class="bi bi-eye me-1"></i>
                        Detail Pesanan

                    </a>

                </div>

            </section>

        @empty

            <!-- EMPTY STATE -->
            <div class="empty-state">

                <i class="bi bi-bag-x empty-icon"></i>

                <h5 class="fw-bold mt-3">
                    Belum Ada Pesanan
                </h5>

                <p class="muted mb-4">
                    Transaksi pembelian Anda akan muncul di sini.
                </p>

                <a href="{{ route('products.index') }}" class="btn btn-gold px-4">
                    <i class="bi bi-shop me-1"></i>
                    Mulai Belanja
                </a>

            </div>

        @endforelse


        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>

    </main>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
