<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }} | Electra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #0b0b0d;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
            padding: 35px 15px;
        }

        .invoice {
            max-width: 850px;
            margin: auto;
            background: #151517;
            border: 1px solid #303030;
            border-radius: 14px;
            padding: 40px;
        }

        .brand {
            color: #d6b45a;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .gold {
            color: #d6b45a;
        }

        .muted {
            color: #999;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #eee;
            --bs-table-border-color: #383838;
        }

        .table th {
            color: #d6b45a;
            background: #202023;
        }

        .table td,
        .table th {
            padding: 13px;
        }

        .total-box {
            background: #202023;
            border: 1px solid #383838;
            padding: 20px;
            border-radius: 10px;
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

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white !important;
                color: #111 !important;
                padding: 0;
            }

            .invoice {
                background: white !important;
                color: #111 !important;
                border: none;
                padding: 0;
                max-width: 100%;
            }

            .brand,
            .gold {
                color: #94742c !important;
            }

            .muted {
                color: #555 !important;
            }

            .table {
                --bs-table-color: #111;
                --bs-table-border-color: #ddd;
            }

            .table th {
                background: #eee !important;
                color: #222 !important;
            }

            .total-box {
                background: #f5f5f5 !important;
                border-color: #ddd;
                color: #111 !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="invoice">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="brand">ELECTRA.</div>
                <p class="muted mb-0">Electronics Marketplace</p>
            </div>

            <div class="text-end">
                <h3 class="fw-bold">INVOICE</h3>
                <div class="gold fw-bold">{{ $order->order_number }}</div>
                <small class="muted">
                    {{ $order->created_at->format('d F Y') }}
                </small>
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="muted small mb-2">DITERBITKAN UNTUK</div>
                <h6 class="fw-bold">{{ $order->user->name ?? '-' }}</h6>
                <div class="muted">{{ $order->user->email ?? '-' }}</div>
                <p class="muted mt-2 mb-0">
                    {{ $order->shipping_address }}
                </p>
            </div>

            <div class="col-md-6">
                <div class="muted small mb-2">INFORMASI TRANSAKSI</div>

                <div class="mb-2">
                    <span class="muted">Nomor pesanan:</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="mb-2">
                    <span class="muted">Tanggal:</span>
                    <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                </div>

                <div class="mb-2">
                    <span class="muted">Pembayaran:</span>
                    <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong>
                </div>

                <div>
                    <span class="muted">Status:</span>
                    <strong>{{ ucfirst($order->status) }}</strong>
                </div>
            </div>
        </div>

        <h6 class="fw-bold mb-3">Rincian Produk</h6>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end text-nowrap">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="text-end text-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-4">
            <div class="col-md-6">
                <div class="total-box">
                    <div class="d-flex justify-content-between">
                        <span>Total Pembayaran</span>
                        <strong class="gold fs-5">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <div class="text-center">
            <h6 class="gold fw-bold">Terima kasih telah berbelanja di Electra.</h6>
            <small class="muted">
                Invoice ini merupakan bukti transaksi yang diterbitkan oleh sistem Electra.
            </small>
        </div>

        <div class="d-flex justify-content-center gap-2 mt-4 no-print">
            <a href="{{ route('buyer.orders.show', $order->id) }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

            <button onclick="window.print()" class="btn btn-gold">
                <i class="bi bi-printer"></i> Cetak Invoice
            </button>
        </div>

    </div>

</body>

</html>
