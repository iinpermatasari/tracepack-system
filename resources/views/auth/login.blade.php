<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — TracePack System</title>
    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .brand-header {
            background-color: #004397;
            color: #ffffff;
        }
        .btn-nipro {
            background-color: #004397;
            border-color: #004397;
            color: #ffffff;
        }
        .btn-nipro:hover {
            background-color: #003170;
            border-color: #003170;
            color: #ffffff;
        }
        .form-control:focus {
            border-color: #004397;
            box-shadow: 0 0 0 0.2rem rgba(0, 67, 151, 0.15);
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <!-- Header Biru Nipro (#004397) -->
                    <!-- Header Biru Nipro (#004397) -->
                    <div class="brand-header p-4 text-center bg-white">
                        <div class="bg-white d-inline-block px-3 py-2 rounded-3 mb-3 shadow-sm">
                            <img src="{{ asset('images/logo-nipro.png') }}" alt="Logo PT Nipro Indonesia Jaya" height="32">
                        </div>
                        <h4 class="fw-bold mb-1">TracePack</h4>
                        <p class="small mb-0 opacity-75">Packaging Traceability System — Dept. 4</p>
                    </div>

                    <!-- Form Login Putih (#FFFFFF) -->
                    <div class="card-body p-4 bg-white">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small" role="alert">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold small text-secondary">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text"
                                           class="form-control"
                                           id="username"
                                           name="username"
                                           value="{{ old('username') }}"
                                           placeholder="Masukkan username"
                                           required
                                           autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                    <input type="password"
                                           class="form-control"
                                           id="password"
                                           name="password"
                                           placeholder="Masukkan password"
                                           required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-nipro w-100 py-2 fw-semibold rounded-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-center text-muted small mt-3 mb-0">
                    &copy; 2026 PT Nipro Indonesia Jaya &bull; Dept. 4
                </p>
            </div>
        </div>
    </div>

</body>
</html>