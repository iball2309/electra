<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Electra Seller</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #0b0b0d;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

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

        .main-content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .gold-text {
            color: #d6b45a;
        }

        .muted {
            color: #999;
        }

        .panel {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .product-row {
            background: #202023;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 12px;
        }

        .info-label {
            color: #999;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
            color: #fff;
        }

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

        .form-select {
            background: #202023;
            color: white;
            border: 1px solid #444;
        }

        .form-select:focus {
            background: #202023;
            color: white;
            border-color: #c5a34e;
            box-shadow: 0 0 0 .2rem rgba(197, 163, 78, .15);
        }

        .btn-gold {
            background: #c5a34e;
            color: #111;
            border: none;
            font-weight: 700;
        }

        .btn-gold:hover {
            background: #dfbd69;
            color: #111;
        }

        hr {
            border-color: #383838;
        }

        @media(max-width: 768px) {
            .main-content {
                padding: 0 12px;
            }

            .navbar {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container-fluid">
            <a href="{{ route('seller.dashboard') }}" class="text-decoration-none brand">
                ELECTRA.
            </a>

            <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left"></i> Pesanan Masuk
            </a>
        </div>
    </nav>

    <div class="main-content">

        <div class="mb-4">
            <h3 class="fw-bold">
                Detail <span class="gold-text">Pesanan</span>
            </h3>
            <p class="muted">Informasi pesanan yang melibatkan produk Anda.</p>
        </div>

        <div class="panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="muted small">Nomor Pesanan</div>
                    <h5 class="gold-text fw-bold mb-1">{{ $order->order_number }}</h5>
                    <small class="muted">
                        {{ $order->created_at->format('d F Y, H:i') }}
                    </small>
                </div>

                <span class="status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <div class="row g-3">

            <div class="col-lg-7">

                <div class="panel">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-box-seam gold-text"></i>
                        Produk yang Anda Jual
                    </h5>

                    @foreach ($sellerItems as $item)
                        <div class="product-row d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <div class="fw-semibold">{{ $item->product_name }}</div>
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

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Produk Anda</span>
                        <h5 class="gold-text fw-bold mb-0">
                            Rp {{ number_format($sellerItems->sum('subtotal'), 0, ',', '.') }}
                        </h5>
                    </div>
                </div>

                <div class="panel">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-geo-alt gold-text"></i>
                        Alamat Pengiriman
                    </h5>

                    <p class="muted mb-0">{{ $order->shipping_address }}</p>
                </div>

            </div>

            <div class="col-lg-5">

                <div class="panel">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person gold-text"></i>
                        Informasi Pembeli
                    </h5>

                    <div class="mb-3">
                        <div class="info-label">Nama Pembeli</div>
                        <div class="info-value">{{ $order->user->name ?? '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $order->user->email ?? '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="info-label">Metode Pembayaran</div>
                        <div class="info-value">
                            {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="info-label">Tanggal Pesanan</div>
                        <div class="info-value">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Status Pesanan</div>
                        <span class="status status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        @if (in_array($order->status, ['menunggu', 'diproses', 'dikirim']))
            <div class="panel">
                <h5 class="fw-bold mb-3">Perbarui Status Pesanan</h5>

                <form action="{{ route('seller.orders.updateStatus', $order->id) }}" method="POST"
                    class="d-flex flex-wrap gap-2">

                    @csrf
                    @method('PATCH')

                    <select name="status" class="form-select" style="max-width:250px" required>
                        <option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="dikirim" {{ $order->status === 'dikirim' ? 'selected' : '' }}>
                            Dikirim
                        </option>

                        <option value="selesai">
                            Selesai
                        </option>
                    </select>

                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-arrow-repeat"></i>
                        Simpan Status
                    </button>
                </form>
            </div>
        @endif

    </div>

</body>

</html>
