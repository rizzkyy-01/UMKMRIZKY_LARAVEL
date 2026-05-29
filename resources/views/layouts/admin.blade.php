<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cirbon Denim</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-bg: #0b0f19;
            --sidebar-hover: #1e293b;
            --accent-color: #2563eb;
            --text-gray: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ECEFF4;
            color: #1e293b;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            padding: 2rem 1.2rem;
            position: fixed;
            width: inherit;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            z-index: 100;
        }

        .brand-section {
            padding: 0 0.5rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            margin-bottom: 2rem;
        }

        .brand-title {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 3px;
            background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: var(--text-gray) !important;
            padding: 0.85rem 1.1rem !important;
            display: flex;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            border-radius: 10px;
        }

        .nav-link i {
            font-size: 1.35rem;
            margin-right: 0.85rem;
            transition: transform 0.3s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background: var(--sidebar-hover);
            transform: translateX(4px);
        }

        .nav-link:hover i {
            transform: scale(1.1);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.25);
        }

        .nav-link.active i {
            color: #ffffff !important;
        }

        .logout-btn {
            color: #f87171 !important;
            font-weight: 600;
            transition: all 0.2s ease;
            margin-top: auto;
            border-radius: 10px;
            padding: 0.85rem 1.1rem !important;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1) !important;
            color: #f87171 !important;
            transform: translateX(4px);
        }

        .main-content {
            margin-left: 16.666667%; 
            min-height: 100vh;
        }

        hr {
            border-top: 1px solid rgba(255,255,255,0.06);
            margin: 1.5rem 0;
            opacity: 1;
        }

        .alert-premium {
            background: #ffffff;
            border-left: 5px solid #22c55e;
            border-radius: 12px;
            color: #1e293b;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-md-2 sidebar d-flex flex-column">
                <div class="brand-section text-center">
                    <h4 class="brand-title mb-1">CIRBON DENIM</h4>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 9px; letter-spacing: 1.5px; opacity: 0.7;">Control Panel</span>
                </div>

                <ul class="nav flex-column flex-grow-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-grid-1x2-fill"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/produk*') ? 'active' : '' }}" href="{{ route('admin.produk') }}">
                            <i class="bi bi-archive-fill"></i> Data Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/transaksi*') ? 'active' : '' }}" href="{{ route('admin.transaksi') }}">
                            <i class="bi bi-receipt-cutoff"></i> Data Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/pelanggan*') ? 'active' : '' }}" href="{{ route('admin.pelanggan') }}">
                            <i class="bi bi-people-fill"></i> Data Pelanggan
                        </a>
                    </li>
                </ul>

                <hr>

                <form action="{{ route('logout') }}" method="POST" class="mt-auto">
                    @csrf
                    <button type="submit" class="nav-link logout-btn border-0 bg-transparent w-100 text-start">
                        <i class="bi bi-box-arrow-right"></i> System Logout
                    </button>
                </form>
            </div>

            <div class="col-md-10 main-content p-5">
                @if(session('success'))
                    <div class="alert alert-premium alert-dismissible fade show shadow-sm border-0 p-3 mb-4" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="top: 15px;"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>