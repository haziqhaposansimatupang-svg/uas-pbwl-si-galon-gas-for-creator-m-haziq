<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — SI Galon &amp; Gas LPG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0d3b66 0%, #0a2a47 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 0.5rem;
            padding: 0.65rem 1rem;
            margin-bottom: 0.25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.16);
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            border-radius: 0.75rem;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row flex-nowrap">
        <aside class="col-auto col-md-3 col-xl-2 px-sm-3 px-2 sidebar text-white d-flex flex-column py-3">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-4 px-2 text-white text-decoration-none">
                <i class="bi bi-droplet-fill fs-3 text-info me-2"></i>
                <div class="d-none d-sm-inline">
                    <div class="fw-bold lh-1">SI Galon &amp; Gas</div>
                    <small class="text-white-50">Depot Langganan</small>
                </div>
            </a>

            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i><span class="d-none d-sm-inline">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pesanans.index') }}" class="nav-link {{ request()->routeIs('pesanans.*') ? 'active' : '' }}">
                        <i class="bi bi-cart-check me-2"></i><span class="d-none d-sm-inline">Data Pesanan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pelanggans.index') }}" class="nav-link {{ request()->routeIs('pelanggans.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i><span class="d-none d-sm-inline">Pelanggan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('produks.index') }}" class="nav-link {{ request()->routeIs('produks.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam me-2"></i><span class="d-none d-sm-inline">Produk &amp; Stok</span>
                    </a>
                </li>
            </ul>

            <hr class="border-secondary">
            <div class="px-2">
                <div class="small text-white-50 d-none d-sm-block mb-1">Masuk sebagai</div>
                <div class="fw-semibold d-none d-sm-block mb-2 text-truncate">{{ Auth::user()->name }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="col py-4 px-md-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-0">@yield('title', 'Dashboard')</h4>
                    <small class="text-muted">@yield('subtitle', 'Sistem Informasi Pencatatan Pesanan & Langganan Galon / Gas LPG')</small>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2 d-none d-md-inline">
                    <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('d M Y') }}
                </span>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
