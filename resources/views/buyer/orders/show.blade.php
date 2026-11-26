<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | Electra</title>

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

        .page-title {
            font-weight: 700;
        }

        .gold-text {
            color: #d6b45a;
        }

        .muted {
            color: #999;
        }

        /* PANEL */
        .panel {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 22px;
        }

        /* PRODUCT */
        .product-row {
            background: #202023;
            border: 1px solid #303030;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 12px;
            transition: .2s ease;
        }

        .product-row:hover {
            border-color: #8d743b;
        }

        /* TRANSACTION INFORMATION */
        .info-label {
            color: #999;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #fff;
            font-weight: 600;
            word-break: break-word;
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

        /* BUTTONS */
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

        /* DIVIDER */
        hr {
            border-color: #383838;
            opacity: 1;
        }

        /* ALERT */
        .alert {
            border-radius: 10px;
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

            .panel {
                padding: 18px;
            }

            .page-header {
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

            <a href="{{ route('buyer.orders') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Riwayat Pesanan
            </a>

        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- PAGE HEADER -->
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h3 class="page-title mb-2">
                    Detail <span class="gold-text">Pesanan</span>
                </h3>

                <p class="muted mb-0">
                    Informasi lengkap transaksi pembelian Anda.
                </p>
            </div>

            <a href="{{ route('buyer.orders.invoice', $order->id) }}" class="btn btn-gold">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Lihat / Cetak Invoice
            </a>

        </div>


        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        <!-- ORDER HEADER -->
        <section class="panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <div class="muted small mb-1">
                        Nomor Pesanan
                    </div>

                    <h5 class="gold-text fw-bold mb-1">
                        {{ $order->order_number }}
                    </h5>

                    <small class="muted">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $order->created_at->format('d F Y, H:i') }}
                    </small>
                </div>

                <div>
                    <span class="status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

            </div>

        </section>


        <!-- ORDER DETAILS -->
        <div class="row g-3">

            <!-- LEFT COLUMN -->
            <div class="col-lg-7">

                <!-- PRODUCT LIST -->
                <section class="panel">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-box-seam gold-text me-2"></i>
                        Produk Pesanan
                    </h5>

                    @foreach ($order->items as $item)
                        <div class="product-row d-flex justify-content-between align-items-center gap-3">

                            <div>
                                <div class="fw-semibold mb-1">
                                    {{ $item->product_name }}
                                </div>

                                <small class="muted">
                                    {{ $item->quantity }} ×
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </small>
                            </div>

                            <div class="gold-text fw-bold text-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>

                        </div>
                    @endforeach

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center gap-3">

                        <span class="fw-bold">
                            Total Pembayaran
                        </span>

                        <h5 class="gold-text fw-bold mb-0 text-nowrap">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </h5>

                    </div>

                </section>


                <!-- SHIPPING ADDRESS -->
                <section class="panel">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-geo-alt gold-text me-2"></i>
                        Alamat Pengiriman
                    </h5>

                    <p class="muted mb-0">
                        {{ $order->shipping_address }}
                    </p>

                </section>

            </div>


            <!-- RIGHT COLUMN -->
            <div class="col-lg-5">

                <!-- TRANSACTION INFORMATION -->
                <section class="panel">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-receipt gold-text me-2"></i>
                        Informasi Transaksi
                    </h5>

                    <div class="mb-3">
                        <div class="info-label">
                            Nama Pembeli
                        </div>

                        <div class="info-value">
                            {{ $order->user->name ?? '-' }}
                        </div>
                    </div>


                    <div class="mb-3">
                        <div class="info-label">
                            Email
                        </div>

                        <div class="info-value">
                            {{ $order->user->email ?? '-' }}
                        </div>
                    </div>


                    <div class="mb-3">
                        <div class="info-label">
                            Metode Pembayaran
                        </div>

                        <div class="info-value">
                            {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
                        </div>
                    </div>


                    <div class="mb-3">
                        <div class="info-label">
                            Tanggal Pesanan
                        </div>

                        <div class="info-value">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>


                    <div>
                        <div class="info-label mb-2">
                            Status Pesanan
                        </div>

                        <span class="status status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                </section>

            </div>

        </div>


        <!-- CANCEL ORDER -->
        @if ($order->status === 'menunggu')
            <section class="panel">

                <h5 class="fw-bold mb-2">
                    <i class="bi bi-x-circle text-danger me-2"></i>
                    Batalkan Pesanan
                </h5>

                <p class="muted">
                    Pesanan yang belum diproses masih dapat dibatalkan.
                </p>

                <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i>
                        Batalkan Pesanan
                    </button>

                </form>

            </section>
        @endif


        <!-- CONFIRM ORDER -->
        @if ($order->status === 'dikirim')
            <section class="panel">

                <h5 class="fw-bold mb-2">
                    <i class="bi bi-check-circle gold-text me-2"></i>
                    Konfirmasi Penerimaan
                </h5>

                <p class="muted">
                    Konfirmasikan setelah barang benar-benar Anda terima.
                </p>

                <form action="{{ route('buyer.orders.confirm', $order->id) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda sudah menerima pesanan ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-check-circle me-1"></i>
                        Pesanan Diterima
                    </button>

                </form>

            </section>
        @endif

    </main>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
