<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $p->nama }} - Wingman Denim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #0f172a;
            --secondary-dark: #020617;
            --accent-blue: #2563eb;
            --bg-light: #ECEFF4;
            --text-main: #1e293b;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
        }

        /* Glassmorphism Navbar */
        .navbar-premium {
            background: rgba(11, 15, 25, 0.96) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Main Container Card */
        .product-container-card {
            background: #ffffff;
            border-radius: 24px !important;
            border: none !important;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.04) !important;
        }

        /* Product Image Layer */
        .product-img {
            height: 100%;
            min-height: 550px;
            max-height: 650px;
            object-fit: cover;
            border-radius: 24px 0 0 24px;
        }
        @media (max-width: 767.98px) {
            .product-img {
                border-radius: 24px 24px 0 0;
                min-height: 400px;
            }
        }

        /* Form Controls */
        .form-select-premium, .form-input-premium {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.9rem;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background-color: #f8fafc;
            color: var(--text-main);
            font-weight: 600;
            transition: all 0.3s;
        }
        .form-select-premium:focus, .form-input-premium:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            background-color: #ffffff;
        }

        /* Custom Breadcrumb */
        .breadcrumb-item a {
            color: #64748b;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .breadcrumb-item.active {
            color: var(--accent-blue);
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Badge Info */
        .info-pill {
            background-color: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 14px;
            padding: 14px;
        }

        /* Action Buttons */
        .btn-premium-action {
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 14px 24px;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-premium-dark {
            background: linear-gradient(145deg, #0f172a 0%, #020617 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 4px 14px rgba(2, 6, 23, 0.18);
        }
        .btn-premium-dark:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(2, 6, 23, 0.28);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-premium shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">WINGMAN <span style="color: var(--accent-blue)">DENIM</span></a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row product-container-card g-0 overflow-hidden">
            
            <div class="col-md-6">
                <img src="{{ asset('images/' . $p->poto) }}" class="img-fluid w-100 product-img" alt="{{ $p->nama }}">
            </div>

            <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
                
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Katalog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $p->kategori }}</li>
                    </ol>
                </nav>

                <h2 class="fw-800 text-dark mb-2" style="font-weight: 800; letter-spacing: -0.5px;">{{ $p->nama }}</h2>
                <h3 class="fw-bold mb-4" style="color: var(--accent-blue); font-weight: 700;">Rp {{ number_format($p->harga, 0, ',', '.') }}</h3>

                <div class="row g-2 mb-4 info-pill">
                    <div class="col-6">
                        <span class="text-muted d-block" style="font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Ketersediaan</span>
                        <span class="small fw-bold {{ $p->stok > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-box-fill me-1"></i>
                            {{ $p->stok > 0 ? 'Stok Ready (' . $p->stok . ')' : 'Habis' }}
                        </span>
                    </div>
                    <div class="col-6 border-start ps-3">
                        <span class="text-muted d-block" style="font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Kategori</span>
                        <span class="small fw-bold text-dark">{{ $p->kategori }}</span>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase text-secondary mb-2" style="font-size: 11px; letter-spacing: 1px;">Deskripsi Produk</h6>
                    <p class="text-muted small lh-lg" style="white-space: pre-line;">{{ $p->deskripsi }}</p>
                </div>

                @if($p->stok > 0)
                <form action="{{ route('keranjang.tambah', $p->id) }}" method="POST" class="m-0">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-7">
                            <label class="fw-bold mb-2 text-dark" style="font-size: 11px; letter-spacing: 0.5px;">PILIH UKURAN:</label>
                            <select name="ukuran" class="form-select form-select-premium" required>
                                <option value="28">28</option>
                                <option value="30">30</option>
                                <option value="32" selected>32</option>
                                <option value="34">34</option>
                                <option value="36">36</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="fw-bold mb-2 text-dark" style="font-size: 11px; letter-spacing: 0.5px;">JUMLAH:</label>
                            <input type="number" name="jumlah" value="1" min="1" max="{{ $p->stok }}" class="form-control form-input-premium">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-premium-action btn-premium-dark text-uppercase">
                            <i class="bi bi-bag-plus-fill me-2"></i> Tambah Ke Keranjang
                        </button>
                    </div>
                </form>
                @else
                <div class="d-grid mb-4">
                    <button class="btn btn-premium-action btn-secondary opacity-70 border-0 py-3" style="border-radius: 14px;" disabled>
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> MAAF, STOK HABIS
                    </button>
                </div>
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-decoration-none text-muted small fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Utama
                    </a>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>