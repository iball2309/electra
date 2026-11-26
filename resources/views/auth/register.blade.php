<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Electra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --gold: #d4af37;
            --dark: #101010;
            --card: #1c1c1c;
            --border: #353535;
        }

        body {
            background: var(--dark);
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .auth-wrapper {
            min-height: 100vh;
        }

        .auth-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
        }

        .brand {
            color: var(--gold);
            letter-spacing: 5px;
            font-weight: 800;
        }

        .brand-icon {
            color: var(--gold);
            font-size: 35px;
        }

        .form-label {
            color: #eee;
            font-size: 14px;
        }

        .form-control {
            background: #292929;
            border: 1px solid #444;
            color: white;
            padding: 12px 14px;
        }

        .form-control::placeholder {
            color: #888;
        }

        .form-control:focus {
            background: #292929;
            color: white;
            border-color: var(--gold);
            box-shadow: 0 0 0 .2rem rgba(212, 175, 55, .12);
        }

        .btn-gold {
            background: var(--gold);
            color: #111;
            border: none;
            font-weight: 700;
            padding: 12px;
            transition: .2s;
        }

        .btn-gold:hover {
            background: #edcc62;
            color: #111;
            transform: translateY(-1px);
        }

        .auth-link {
            color: var(--gold);
            text-decoration: none;
        }

        .auth-link:hover {
            color: #edcc62;
        }

        .divider {
            border-color: #444;
        }
    </style>
</head>

<body>

    <div class="container auth-wrapper d-flex align-items-center justify-content-center py-5">

        <div class="row justify-content-center w-100">

            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">

                <div class="auth-card shadow-lg p-4 p-md-5">

                    {{-- BRAND --}}
                    <div class="text-center mb-4">

                        <i class="bi bi-lightning-charge-fill brand-icon"></i>

                        <h2 class="brand mt-2 mb-2">
                            ELECTRA
                        </h2>

                        <p class="text-secondary mb-0">
                            Join the Electra Experience
                        </p>

                    </div>

                    <hr class="divider mb-4">

                    {{-- ERROR MESSAGE --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- REGISTER FORM --}}
                    <form action="{{ route('register') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-dark border-secondary text-secondary">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input type="text" name="name" class="form-control"
                                    placeholder="Enter your full name" value="{{ old('name') }}" required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-dark border-secondary text-secondary">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email" name="email" class="form-control" placeholder="name@example.com"
                                    value="{{ old('email') }}" required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-dark border-secondary text-secondary">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Minimum 8 characters" required>

                                <button class="btn btn-dark border-secondary text-secondary" type="button"
                                    onclick="togglePassword('password', 'eyePassword')">
                                    <i class="bi bi-eye" id="eyePassword"></i>
                                </button>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-dark border-secondary text-secondary">
                                    <i class="bi bi-shield-lock"></i>
                                </span>

                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Confirm your password" required>

                                <button class="btn btn-dark border-secondary text-secondary" type="button"
                                    onclick="togglePassword('password_confirmation', 'eyeConfirm')">
                                    <i class="bi bi-eye" id="eyeConfirm"></i>
                                </button>

                            </div>

                        </div>

                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-person-plus me-2"></i>
                            CREATE ACCOUNT
                        </button>

                    </form>

                    <div class="text-center mt-4">

                        <p class="text-secondary small mb-0">
                            Already have an account?

                            <a href="{{ route('login') }}" class="auth-link fw-bold">
                                Sign In
                            </a>
                        </p>

                    </div>

                </div>

                <div class="text-center mt-4">
                    <small class="text-secondary">
                        &copy; {{ date('Y') }} Electra. All rights reserved.
                    </small>
                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword(inputId, iconId) {
            const password = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>

</html>
