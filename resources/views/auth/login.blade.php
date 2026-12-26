<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#004397">
    <title>Masuk — TracePack System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --nipro-blue: #004397;
            --nipro-blue-dark: #003170;
        }

        body {
            min-height: 100vh;
            background: #edf2f8;
            color: #172b45;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 1rem;
        }

        .login-frame {
            width: min(1120px, 100%);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            background: #fff;
            box-shadow: 0 1.25rem 3.5rem rgba(18, 46, 79, 0.12);
        }

        .login-visual {
            min-height: 610px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2.5rem;
            padding: clamp(2rem, 5vw, 3.5rem);
            background: var(--nipro-blue);
            color: #fff;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 0.85rem;
            width: fit-content;
            color: #fff;
            text-decoration: none;
        }

        .brand-lockup img {
            width: auto;
            object-fit: contain;
        }

        .brand-mark {
            min-width: 3.5rem;
            height: 2.6rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 0.65rem;
            border-radius: 0.65rem;
            background: #fff;
        }

        .brand-mark img {
            max-width: 7.5rem;
            max-height: 1.8rem;
        }

        .brand-divider {
            height: 2rem;
            border-left: 1px solid rgba(255, 255, 255, 0.45);
        }

        .brand-name {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .login-intro {
            max-width: 550px;
        }

        .login-intro h1 {
            max-width: 520px;
            margin-bottom: 1rem;
            font-size: clamp(2rem, 4vw, 3.1rem);
            font-weight: 700;
            letter-spacing: -0.035em;
            line-height: 1.1;
        }

        .login-intro p {
            max-width: 470px;
            margin: 0;
            color: rgba(255, 255, 255, 0.78);
            font-size: 1rem;
            line-height: 1.65;
        }

        .flow-board {
            max-width: 550px;
            padding: 1.35rem;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 1.1rem;
            background: rgba(255, 255, 255, 0.08);
        }

        .flow-heading {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 1.25rem;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .flow-track {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.5rem;
        }

        .flow-track::before {
            position: absolute;
            top: 1.35rem;
            right: 12%;
            left: 12%;
            border-top: 1px solid rgba(255, 255, 255, 0.42);
            content: '';
        }

        .flow-step {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.6rem;
            text-align: center;
        }

        .flow-icon {
            width: 2.7rem;
            height: 2.7rem;
            display: grid;
            place-items: center;
            border: 1px solid rgba(0, 67, 151, 0.12);
            border-radius: 0.85rem;
            background: #fff;
            color: var(--nipro-blue);
            font-size: 1.1rem;
        }

        .flow-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.78rem;
            font-weight: 600;
            line-height: 1.25;
        }

        .login-form-panel {
            display: flex;
            align-items: center;
            padding: clamp(2rem, 5vw, 3.5rem);
        }

        .login-form-inner {
            width: 100%;
            max-width: 390px;
            margin: auto;
        }

        .login-form-inner h2 {
            color: var(--nipro-blue);
            font-size: 1.8rem;
        }

        .login-form-inner .form-label {
            color: #42566f;
        }

        .login-form-inner .input-group-text {
            min-width: 2.9rem;
            justify-content: center;
            color: #506782;
        }

        .login-form-inner .form-control {
            min-height: 48px;
        }

        .form-control:focus {
            border-color: var(--nipro-blue);
            box-shadow: 0 0 0 0.2rem rgba(0, 67, 151, 0.15);
        }

        .password-toggle {
            min-width: 3rem;
            color: #42566f;
        }

        .password-toggle:hover {
            border-color: var(--nipro-blue);
            color: var(--nipro-blue);
        }

        .btn-nipro {
            border-color: var(--nipro-blue);
            background: var(--nipro-blue);
            color: #fff;
        }

        .btn-nipro:hover,
        .btn-nipro:focus-visible {
            border-color: var(--nipro-blue-dark);
            background: var(--nipro-blue-dark);
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .login-visual {
                min-height: auto;
                gap: 2rem;
            }

            .login-intro h1 {
                max-width: 650px;
            }

            .flow-board {
                max-width: none;
            }

            .login-form-panel {
                padding: 2.5rem;
            }
        }

        @media (max-width: 575.98px) {
            .login-shell {
                padding: 1rem 0.75rem;
            }

            .login-frame {
                border-radius: 1.1rem;
            }

            .login-visual {
                gap: 1.7rem;
                padding: 1.5rem;
            }

            .brand-lockup {
                gap: 0.55rem;
            }

            .brand-lockup img {
                max-width: 95px;
                max-height: 29px;
            }

            .brand-mark {
                min-width: 0;
                height: 2.25rem;
                padding: 0 0.45rem;
            }

            .brand-mark img {
                max-width: 5.4rem;
                max-height: 1.5rem;
            }

            .brand-name {
                font-size: 0.95rem;
            }

            .login-intro h1 {
                font-size: 2rem;
            }

            .login-intro p {
                font-size: 0.93rem;
            }

            .flow-board {
                padding: 1rem 0.7rem;
            }

            .flow-track {
                gap: 0.25rem;
            }

            .flow-track::before {
                top: 1.2rem;
            }

            .flow-icon {
                width: 2.4rem;
                height: 2.4rem;
                border-radius: 0.75rem;
            }

            .flow-label {
                font-size: 0.7rem;
            }

            .login-form-panel {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <div class="container">
            <div class="login-frame mx-auto">
                <div class="row g-0">
                    <section class="col-lg-7 login-visual" aria-labelledby="login-intro-title">
                        <div class="brand-lockup" aria-label="PT Nipro Indonesia Jaya dan TracePack">
                            <span class="brand-mark">
                                <img src="{{ asset('images/logo-nipro.png') }}" alt="Logo PT Nipro Indonesia Jaya" height="28">
                            </span>
                            <span class="brand-divider" aria-hidden="true"></span>
                            <span class="brand-mark">
                                <img src="{{ asset('images/logo-tracepack.png') }}" alt="Logo TracePack" height="28">
                            </span>
                            <span class="brand-name">TracePack</span>
                        </div>

                        <div class="login-intro">
                            <h1 id="login-intro-title">Traceability produksi, dari batch hingga box.</h1>
                            <p>
                                Catat hasil produksi, proses packing, dan label box dalam satu alur yang mudah ditelusuri.
                            </p>
                        </div>

                        <div class="flow-board" aria-label="Diagram alur traceability produksi">
                            <div class="flow-heading">
                                <i class="bi bi-diagram-3" aria-hidden="true"></i>
                                <span>Alur traceability</span>
                            </div>
                            <div class="flow-track">
                                <div class="flow-step">
                                    <span class="flow-icon"><i class="bi bi-cpu" aria-hidden="true"></i></span>
                                    <span class="flow-label">Produksi</span>
                                </div>
                                <div class="flow-step">
                                    <span class="flow-icon"><i class="bi bi-layers" aria-hidden="true"></i></span>
                                    <span class="flow-label">Blister</span>
                                </div>
                                <div class="flow-step">
                                    <span class="flow-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                                    <span class="flow-label">Packing</span>
                                </div>
                                <div class="flow-step">
                                    <span class="flow-icon"><i class="bi bi-upc-scan" aria-hidden="true"></i></span>
                                    <span class="flow-label">Label &amp; trace</span>
                                </div>
                            </div>
                        </div>

                        <div class="small text-white-50">PT Nipro Indonesia Jaya <span class="mx-1">•</span> Dept. 4</div>
                    </section>

                    <section class="col-lg-5 login-form-panel" aria-labelledby="login-form-title">
                        <div class="login-form-inner">
                            <div class="mb-4">
                                <h2 id="login-form-title" class="fw-bold mb-2">Masuk ke TracePack</h2>
                                <p class="text-muted mb-0">Gunakan akun Anda untuk membuka dashboard produksi.</p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger py-2 small" role="alert">
                                    <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="{{ route('login.post') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold small">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-person" aria-hidden="true"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control"
                                               id="username"
                                               name="username"
                                               value="{{ old('username') }}"
                                               placeholder="Masukkan username"
                                               autocomplete="username"
                                               required
                                               autofocus>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold small">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-lock" aria-hidden="true"></i>
                                        </span>
                                        <input type="password"
                                               class="form-control"
                                               id="password"
                                               name="password"
                                               placeholder="Masukkan password"
                                               autocomplete="current-password"
                                               required>
                                        <button type="button"
                                                class="btn btn-outline-secondary password-toggle"
                                                id="toggle-password"
                                                aria-label="Tampilkan password"
                                                aria-controls="password"
                                                aria-pressed="false"
                                                title="Tampilkan password">
                                            <i class="bi bi-eye" id="toggle-password-icon" aria-hidden="true"></i>
                                            <span class="visually-hidden" id="toggle-password-label">Tampilkan password</span>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-nipro w-100 py-2 fw-semibold rounded-3">
                                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk ke Sistem
                                </button>
                            </form>

                            <p class="small text-muted mt-4 mb-0">
                                <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>
                                Hak akses dashboard mengikuti akun yang digunakan.
                            </p>
                        </div>
                    </section>
                </div>
            </div>

            <p class="text-center text-muted small mt-3 mb-0">
                &copy; {{ now()->year }} PT Nipro Indonesia Jaya <span class="mx-1">•</span> Dept. 4
            </p>
        </div>
    </main>

    <script>
        (() => {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('toggle-password');
            const passwordToggleIcon = document.getElementById('toggle-password-icon');
            const passwordToggleLabel = document.getElementById('toggle-password-label');

            passwordToggle.addEventListener('click', () => {
                const isPasswordHidden = passwordInput.type === 'password';
                const toggleLabel = isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password';

                passwordInput.type = isPasswordHidden ? 'text' : 'password';
                passwordToggle.setAttribute('aria-label', toggleLabel);
                passwordToggle.setAttribute('aria-pressed', String(isPasswordHidden));
                passwordToggle.setAttribute('title', toggleLabel);
                passwordToggleIcon.classList.toggle('bi-eye', !isPasswordHidden);
                passwordToggleIcon.classList.toggle('bi-eye-slash', isPasswordHidden);
                passwordToggleLabel.textContent = toggleLabel;
            });
        })();
    </script>
</body>
</html>
