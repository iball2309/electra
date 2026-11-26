<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | Electra</title>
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

        .main {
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

        .order-card {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 23px;
            margin-bottom: 18px;
        }

        .order-line {
            border-bottom: 1px solid #303030;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .status {
            padding: 7px 13px;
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

        .btn-gold {
            background: #c5a34e;
            color: #111;
            border: 0;
            font-weight: 700;
        }

        .btn-gold:hover {
            background: #dfbd69;
            color: #111;
        }

        .empty {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 60px 20px;
            text-align: center;
        }

        .pagination {
            --bs-pagination-bg: #202023;
            --bs-pagination-color: #ddd;
            --bs-pagination-border-color: #383838;
            --bs-pagination-active-bg: #c5a34e;
            --bs-pagination-active-color: #111;
            --bs-pagination-active-border-color: #c5a34e;
        }

        @media(max-width:768px) {
            .main {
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
            <a href="{{ route('buyer.dashboard') }}" class="text-decoration-none brand">ELECTRA.</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-shop"></i> Katalog
            </a>
        </div>
    </nav>

    <main class="main">
        <h3 class="fw-bold">Riwayat <span class="gold">Pesanan</span></h3>
        <p class="muted mb-4">Pantau seluruh transaksi pembelian Anda.</p>

        @forelse($orders as $order)
            <div class="order-card">
                <div class="order-line d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <div class="gold fw-bold">{{ $order->order_number }}</div>
                        <small class="muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                    </div>
                    <span class="status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between gap-3 mb-2">
                        <div>
                            <div class="fw-semibold">{{ $item->product_name }}</div>
                            <small class="muted">{{ $item->quantity }} × Rp
                                {{ number_format($item->price, 0, ',', '.') }}</small>
                        </div>
                        <div class="gold text-nowrap">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <hr style="border-color:#383838">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <small class="muted">Total pembayaran</small>
                        <div class="gold fw-bold fs-5">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <a href="{{ route('buyer.orders.show', $order->id) }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-eye"></i> Detail Pesanan
                    </a>
                </div>
            </div>
        @empty
            <div class="empty">
                <i class="bi bi-bag-x gold" style="font-size:55px"></i>
                <h5 class="mt-3 fw-bold">Belum Ada Pesanan</h5>
                <p class="muted">Transaksi pembelian Anda akan muncul di sini.</p>
                <a href="{{ route('products.index') }}" class="btn btn-gold">
                    Mulai Belanja
                </a>
            </div>
        @endforelse

        <div class="mt-4">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    </main>
</body>

</html>
