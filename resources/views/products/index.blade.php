    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Electra | Premium Electronics Store</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

        <style>
            :root {
                --gold: #d4af37;
                --dark: #101010;
                --card: #1c1c1c;
            }

            body {
                background: #f8f8f8;
                font-family: Arial, sans-serif;
            }

            /* NAVBAR */
            .navbar {
                background: var(--dark);
                padding: 18px 0;
            }

            .navbar-brand {
                color: var(--gold);
                font-weight: 800;
                letter-spacing: 4px;
                font-size: 25px;
            }

            .navbar-brand:hover {
                color: var(--gold);
            }

            .nav-link {
                color: #ddd;
                margin: 0 8px;
            }

            .nav-link:hover {
                color: var(--gold);
            }

            .btn-gold {
                background: var(--gold);
                color: #111;
                font-weight: 600;
                border: none;
            }

            .btn-gold:hover {
                background: #e8c65c;
                color: #111;
            }

            /* HERO */
            .hero {
                background: linear-gradient(110deg, #101010, #292929);
                color: white;
                padding: 85px 0;
            }

            .hero h1 {
                font-size: clamp(35px, 5vw, 55px);
                font-weight: 800;
                line-height: 1.2;
            }

            .hero h1 span {
                color: var(--gold);
            }

            .hero p {
                color: #aaa;
                max-width: 500px;
                line-height: 1.8;
            }

            .hero-label {
                color: var(--gold);
                letter-spacing: 3px;
                font-size: 12px;
                font-weight: 700;
            }

            .hero-image {
                max-height: 320px;
                width: 100%;
                object-fit: contain;
            }

            /* SECTION */
            .section-title {
                font-weight: 800;
                color: #171717;
            }

            .section-subtitle {
                color: #888;
            }

            /* PRODUCT CARD */
            .product-card {
                border: 1px solid #eee;
                border-radius: 14px;
                overflow: hidden;
                transition: .3s;
                height: 100%;
                background: white;
            }

            .product-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 12px 30px rgba(0, 0, 0, .09);
            }

            .product-image {
                height: 220px;
                width: 100%;
                object-fit: contain;
                padding: 20px;
                background: #f5f5f5;
            }

            .product-category {
                font-size: 12px;
                color: #999;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .product-name {
                font-weight: 700;
                font-size: 16px;
                color: #222;
            }

            .product-price {
                color: #a58420;
                font-size: 18px;
                font-weight: 800;
            }

            .product-stock {
                font-size: 12px;
                color: #888;
            }

            .btn-detail {
                border: 1px solid #222;
                color: #222;
                font-size: 13px;
                font-weight: 600;
            }

            .btn-detail:hover {
                background: #222;
                color: white;
            }

            /* FOOTER */
            .footer {
                background: #101010;
                color: #aaa;
                padding: 35px 0;
            }

            .footer-brand {
                color: var(--gold);
                letter-spacing: 4px;
                font-weight: 800;
            }

            .pagination {
                justify-content: center;
            }

            .page-link {
                color: #222;
            }

            .active>.page-link {
                background: var(--gold);
                border-color: var(--gold);
                color: #111;
            }
        </style>
    </head>

    <body>

        {{-- NAVBAR --}}
        <nav class="navbar navbar-expand-lg sticky-top">

            <div class="container">

                <a class="navbar-brand" href="{{ route('products.index') }}">
                    ELECTRA
                </a>

                <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarElectra">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse" id="navbarElectra">

                    <ul class="navbar-nav mx-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.index') }}">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#products">
                                Products
                            </a>
                        </li>

                    </ul>

                    <div class="d-flex align-items-center gap-2">

                        @auth

                            @if (auth()->user()->role === 'pembeli')
                                <a href="{{ route('buyer.cart') }}" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-cart3"></i>
                                    Cart
                                </a>
                            @endif

                            <a href="{{ auth()->user()->role === 'penjual' ? route('seller.dashboard') : route('buyer.dashboard') }}"
                                class="btn btn-gold btn-sm">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                                Login
                            </a>

                            <a href="{{ route('register') }}" class="btn btn-gold btn-sm">
                                Register
                            </a>

                        @endauth

                    </div>

                </div>

            </div>

        </nav>


        {{-- HERO SECTION --}}
        <section class="hero">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-lg-6 mb-4 mb-lg-0">

                        <span class="hero-label">
                            PREMIUM ELECTRONICS STORE
                        </span>

                        <h1 class="mt-3 mb-4">
                            Experience The
                            <span>Future</span>
                            Of Technology.
                        </h1>

                        <p>
                            Discover premium electronic products with
                            exceptional quality and modern technology.
                            Find your next favorite device at Electra.
                        </p>

                        <a href="#products" class="btn btn-gold px-4 py-3 mt-3">
                            Explore Products
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                    </div>

                    <div class="col-lg-6 text-center">

                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=900" class="hero-image"
                            alt="Premium Smartphone">

                    </div>

                </div>

            </div>

        </section>


        {{-- PRODUCT SECTION --}}
        <section class="py-5" id="products">

            <div class="container">

                <div class="text-center mb-5">

                    <span class="hero-label">OUR COLLECTION</span>

                    <h2 class="section-title mt-2">
                        Explore Our Products
                    </h2>

                    <p class="section-subtitle">
                        Discover the latest electronics collection from Electra.
                    </p>

                </div>


                {{-- NOTIFICATION --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif


                <div class="row g-4">

                    @forelse($products as $product)
                        <div class="col-6 col-md-4 col-lg-3">

                            <div class="product-card">

                                @php
                                    $imageUrl = $product->image
                                        ? (filter_var($product->image, FILTER_VALIDATE_URL)
                                            ? $product->image
                                            : asset('storage/' . $product->image))
                                        : null;
                                @endphp

                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" class="product-image" alt="{{ $product->name }}">
                                @else
                                    <div class="product-image d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary fs-1"></i>
                                    </div>
                                @endif

                                <div class="p-3">

                                    <div class="product-category mb-2">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </div>

                                    <h6 class="product-name mb-2">
                                        {{ $product->name }}
                                    </h6>

                                    <div class="product-price mb-2">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>

                                    <div class="product-stock mb-3">

                                        @if ($product->stock > 0)
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                            Stock: {{ $product->stock }}
                                        @else
                                            <span class="text-danger">
                                                <i class="bi bi-x-circle-fill"></i>
                                                Out of Stock
                                            </span>
                                        @endif

                                    </div>

                                    <a href="{{ route('products.show', $product->slug) }}"
                                        class="btn btn-detail w-100">
                                        View Details
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="text-center py-5">

                                <i class="bi bi-box-seam fs-1 text-secondary"></i>

                                <h5 class="mt-3">
                                    No Products Available
                                </h5>

                                <p class="text-secondary">
                                    Products will appear here once they are added.
                                </p>

                            </div>

                        </div>
                    @endforelse

                </div>


                {{-- PAGINATION --}}
                <div class="mt-5">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </section>


        {{-- FOOTER --}}
        <footer class="footer">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-md-6 text-center text-md-start">

                        <h5 class="footer-brand">
                            ELECTRA
                        </h5>

                        <p class="small mb-0">
                            Premium Electronics Store.
                        </p>

                    </div>

                    <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">

                        <small>
                            &copy; {{ date('Y') }} Electra.
                            All rights reserved.
                        </small>

                    </div>

                </div>

            </div>

        </footer>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    </body>

    </html>
