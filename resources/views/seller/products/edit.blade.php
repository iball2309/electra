<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Electra</title>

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
            padding: 45px 0;
            min-height: 75vh;
        }

        .form-card {
            background: var(--card);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
        }

        .form-label {
            color: #ddd;
            font-weight: 600;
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

        .image-preview {
            width: 180px;
            height: 180px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 10px;
            margin-top: 15px;
        }

        .help-text {
            color: var(--muted);
            font-size: 13px;
        }

        footer {
            border-top: 1px solid #333;
            color: var(--muted);
            padding: 25px 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand brand" href="{{ route('seller.dashboard') }}">
                <i class="bi bi-lightning-charge-fill"></i> ELECTRA
            </a>

            <div class="navbar-nav ms-auto flex-row gap-3">
                <a class="nav-link" href="{{ route('seller.dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('seller.products') }}">Produk Saya</a>
            </div>
        </div>
    </nav>

    <section class="page-section">
        <div class="container">

            <div class="mb-4">
                <h2 class="fw-bold">Edit Produk</h2>
                <p class="text-secondary">
                    Perbarui informasi produk yang kamu jual.
                </p>
            </div>

            <div class="form-card">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data berikut:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('seller.products.manage.update', $product->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Produk</label>

                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', $product->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Kategori Produk</label>

                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi Produk</label>

                            <textarea name="description" id="description" rows="5" class="form-control"
                                placeholder="Masukkan deskripsi produk...">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="price" class="form-label">Harga Produk (Rp)</label>

                            <input type="number" name="price" id="price" class="form-control"
                                value="{{ old('price', $product->price) }}" min="0" step="1" required>
                        </div>

                        <div class="col-md-6">
                            <label for="stock" class="form-label">Stok Produk</label>

                            <input type="number" name="stock" id="stock" class="form-control"
                                value="{{ old('stock', $product->stock) }}" min="0" required>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label">Foto Produk</label>

                            <div>
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" id="preview"
                                        class="image-preview" alt="Foto produk">
                                @else
                                    <img id="preview" class="image-preview" alt="Preview foto produk"
                                        style="display: none;">
                                @endif
                            </div>

                            <input type="file" name="image" id="image" class="form-control mt-3"
                                accept=".jpg,.jpeg,.png">

                            <div class="help-text mt-2">
                                Kosongkan jika tidak ingin mengganti foto.
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </div>
                        </div>

                    </div>

                    <hr class="border-secondary my-4">

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-gold px-4 py-2">
                            <i class="bi bi-save"></i> Update Produk
                        </button>

                        <a href="{{ route('seller.products') }}" class="btn btn-outline-gold px-4 py-2">
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </section>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} ELECTRA. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const imageInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        imageInput.addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    </script>

</body>

</html>
