<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Electra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            padding: 40px;
        }

        .page-title {
            font-weight: 700;
        }

        .gold-text {
            color: #d6b45a;
        }

        .text-muted {
            color: #999 !important;
        }

        .content-card {
            background: #151517;
            border: 1px solid #292929;
            border-radius: 14px;
            padding: 25px;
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

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #eee;
            --bs-table-border-color: #303030;
            --bs-table-hover-bg: #202023;
            --bs-table-hover-color: #fff;
            margin-bottom: 0;
        }

        .table th {
            background: #202023;
            color: #d6b45a;
            padding: 16px;
            border-bottom: 1px solid #383838;
            white-space: nowrap;
        }

        .table td {
            padding: 16px;
            vertical-align: middle;
        }

        .badge-count {
            background: #332b19;
            color: #e4c46d;
            padding: 7px 12px;
            border-radius: 20px;
        }

        .btn-outline-warning {
            color: #d6b45a;
            border-color: #d6b45a;
        }

        .btn-outline-warning:hover {
            background: #d6b45a;
            color: #111;
        }

        .btn-outline-danger {
            border-color: #a94444;
            color: #e47c7c;
        }

        .btn-outline-danger:hover {
            background: #a94444;
            color: white;
        }

        .alert {
            border: none;
            border-radius: 10px;
        }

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

        @media(max-width: 768px) {
            .main-content {
                padding: 22px 12px;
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

            <div class="text-white">
                <span class="me-3">{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="main-content">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h3 class="page-title">
                    Kelola <span class="gold-text">Kategori</span>
                </h3>
                <p class="text-muted mb-0">Kelola kategori produk Electra.</p>
            </div>

            <a href="{{ route('seller.categories.create') }}" class="btn btn-gold px-3 py-2">
                <i class="bi bi-plus-lg"></i> Tambah Kategori
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Daftar Kategori</h5>
                <span class="text-muted">
                    Total: {{ $categories->total() }} kategori
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td>{{ $category->description ?: '-' }}</td>

                                <td>
                                    <span class="badge-count">
                                        {{ $category->products_count }} Produk
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('seller.categories.edit', $category->id) }}"
                                        class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('seller.categories.destroy', $category->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-tags fs-1 d-block mb-2"></i>
                                    Belum ada kategori produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
