<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori | Electra</title>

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
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .gold-text {
            color: #d6b45a;
        }

        .text-muted {
            color: #999 !important;
        }

        .form-card {
            background: #151517;
            border: 1px solid #292929;
            padding: 32px;
            border-radius: 15px;
        }

        .form-label {
            color: #e6e6e6;
            font-weight: 600;
        }

        .form-control {
            background: #202023;
            color: white;
            border: 1px solid #383838;
            padding: 13px;
            border-radius: 8px;
        }

        .form-control:focus {
            background: #202023;
            color: white;
            border-color: #c5a34e;
            box-shadow: 0 0 0 .2rem rgba(197, 163, 78, .15);
        }

        .form-control::placeholder {
            color: #777;
        }

        .form-control:focus::placeholder {
            color: #999;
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

        .btn-outline-secondary {
            color: #ddd;
            border-color: #555;
        }

        .btn-outline-secondary:hover {
            background: #333;
            color: white;
        }

        .invalid-feedback {
            color: #ff8585;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container-fluid">
            <a href="{{ route('seller.dashboard') }}" class="text-decoration-none brand">
                ELECTRA.
            </a>
        </div>
    </nav>

    <div class="main-content">

        <div class="mb-4">
            <a href="{{ route('seller.categories.index') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Kembali ke kategori
            </a>

            <h3 class="fw-bold mt-3">
                Tambah <span class="gold-text">Kategori</span>
            </h3>

            <p class="text-muted">Masukkan informasi kategori produk baru.</p>
        </div>

        <div class="form-card">

            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Nama Kategori</label>

                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        placeholder="Contoh: Smartphone" value="{{ old('name') }}" required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi Kategori</label>

                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5"
                        placeholder="Masukkan deskripsi kategori...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('seller.categories.index') }}" class="btn btn-outline-secondary px-3">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-gold px-3">
                        <i class="bi bi-save"></i> Simpan Kategori
                    </button>
                </div>

            </form>

        </div>
    </div>

</body>

</html>
