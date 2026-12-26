<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TracePack') — PT Nipro Indonesia Jaya</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-tracepack.png') }}">
    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-nipro {
            background-color: #ffffff;
            border-top: 4px solid #004397;
            border-bottom: 1px solid #e2e8f0;
        }
        .text-nipro {
            color: #004397 !important;
        }
        .bg-nipro {
            background-color: #004397 !important;
            color: #ffffff !important;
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
    </style>
    @stack('styles')
</head>
<body>

    @php
        $brandHomeRoute = route('login');
        if (Auth::check()) {
            $brandHomeRoute = match (Auth::user()->role) {
                'operator_1' => route('operator1.dashboard'),
                'operator_2' => route('operator2.dashboard'),
                'supervisor' => route('supervisor.dashboard'),
                default => route('login'),
            };
        }
    @endphp

    <nav class="navbar navbar-expand-lg navbar-nipro sticky-top shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ $brandHomeRoute }}">
                <img src="{{ asset('images/logo-nipro.png') }}" alt="Logo Nipro" height="24">
                <span class="text-muted opacity-25">|</span>
                <img src="{{ asset('images/logo-tracepack.png') }}" alt="Logo TracePack" height="28">
                <span class="fw-bold text-nipro ms-1">TracePack</span>
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarContent"
                    aria-label="Toggle navigation"
                    aria-controls="navbarContent"
                    aria-expanded="false">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Slot Menu Navigasi Sesuai Peran -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    @yield('nav-menu')
                </ul>

                <!-- Info User Login & Tombol Logout -->
                @auth
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-md-block">
                        <div class="fw-semibold small text-dark">{{ Auth::user()->name }}</div>
                        <span class="badge bg-nipro text-uppercase" style="font-size: 0.7rem;">
                            {{ str_replace('_', ' ', Auth::user()->role) }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Konten Utama Halaman -->
    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>