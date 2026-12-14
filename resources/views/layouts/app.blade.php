<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM-ASET IT') - PT. Shuangfei Electric Systems Manufacturing</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bulet.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-red: #C8102E;
            --brand-red-dark: #9E0B22;
            --brand-red-soft: #FEF2F2;
        }
        body {
            background-color: #F8FAFC;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #FFFFFF;
            border-right: 1px solid #E2E8F0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }
        .sidebar-header {
            background-color: var(--brand-red);
            color: #FFFFFF;
            padding: 1.25rem;
        }
        .nav-link-custom {
            color: #334155;
            font-weight: 500;
            padding: 0.7rem 1rem;
            border-radius: 0.5rem;
            margin: 0.2rem 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .nav-link-custom:hover {
            background-color: var(--brand-red-soft);
            color: var(--brand-red);
        }
        .nav-link-custom.active {
            background-color: var(--brand-red);
            color: #FFFFFF;
        }
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
        }
        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.9rem 1.75rem;
        }
        .btn-red {
            background-color: var(--brand-red);
            border-color: var(--brand-red);
            color: #FFFFFF;
        }
        .btn-red:hover {
            background-color: var(--brand-red-dark);
            border-color: var(--brand-red-dark);
            color: #FFFFFF;
        }
        .card-clean {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        @media print {
            .sidebar, .topbar, .no-print {
                display: none !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
            body {
                background-color: #FFFFFF !important;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar d-flex flex-column">
        <div class="sidebar-header">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-bulet.png') }}" alt="Logo Perusahaan" class="bg-white rounded p-1" style="height: 38px; width: 38px; object-fit: contain;">
                <div>
                    <div class="fw-bold lh-1">SIM-ASET IT</div>
                    <small class="opacity-75" style="font-size: 0.72rem;">PT. Shuangfei Electric</small>
                </div>
            </div>
        </div>

        <nav class="mt-3 flex-grow-1">
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('asets.index') }}" class="nav-link-custom {{ request()->routeIs('asets.index') ? 'active' : '' }}">
                <i class="bi bi-laptop"></i> Kelola Data Aset
            </a>
            <a href="{{ route('kategoris.index') }}" class="nav-link-custom {{ request()->routeIs('kategoris.index') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kelola Kategori
            </a>
            <a href="{{ route('asets.laporan') }}" class="nav-link-custom {{ request()->routeIs('asets.laporan') ? 'active' : '' }}">
                <i class="bi bi-printer"></i> Cetak Laporan
            </a>
        </nav>

        <div class="p-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h6>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                    <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->nama }}
                </span>
            </div>
        </header>

        <main class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>