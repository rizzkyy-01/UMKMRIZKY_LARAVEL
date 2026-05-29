<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cirbon Denim - Official Store</title>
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

        /* Top Ticker Premium */
        .promo-ticker {
            background: linear-gradient(90deg, #0b0f19 0%, #1e293b 100%);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 8px 0;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255,255,255,0.05);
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
        .search-input {
            background: rgba(255,255,255,0.06) !important;
            border: 1px solid rgba(255,255,255,0.12) !important;
            color: white !important;
            font-size: 0.8rem;        }
            border-radius: 10px;
            transition: all 0.3s ease;

        .search-input:focus {
            background: rgba(255,255,255,0.12) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
            border-color: rgba(255,255,255,0.3) !important;
        }
        .btn-search {
            border-radius: 0 10px 10px 0;
            background: var(--accent-blue);
            border: none;
        }

        /* Hero Section dengan Overlay Gelap Mewah */
        .hero-section {
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(2, 6, 23, 0.85)), url('https://images.unsplash.com/photo-1541194577141-afc712e7bbfe?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 160px 0;
            text-align: center;
        }
        .hero-section h1 {
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.15;
        }
        .btn-explore {
            background: #ffffff;
            color: var(--secondary-dark);
            font-weight: 700;
            border-radius: 12px;
            padding: 12px 35px;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-explore:hover {
            background: #f8fafc;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255,255,255,0.1);
        }

        /* About Section Premium White Card */
        .about-section { 
            padding: 100px 0; 
            background-color: var(--bg-light); 
        }
        .about-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: none;
        }
        .about-img-frame img { 
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15); 
            transition: transform 0.4s; 
        }
        .about-img-frame:hover img { 
            transform: scale(1.02); 
        }
        .about-badge { 
            color: var(--accent-blue); 
            font-weight: 800; 
            letter-spacing: 2px; 
            font-size: 0.75rem; 
        }

        /* Premium Product Cards */
        .premium-card { 
            background: #ffffff; 
            border-radius: 20px !important;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); 
            border: none !important;
        }
        .premium-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08) !important;
        }
        .premium-img-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            overflow: hidden;
        }
        .premium-img-wrapper img {
            width: 100%; 
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .premium-card:hover .premium-img-wrapper img { 
            transform: scale(1.05); 
        }

        /* Badges Overlay */
        .card-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 2;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 6px 12px;
            border-radius: 8px;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* Filter Pills Modern */
        .category-filter .btn {
            border-radius: 12px; 
            padding: 10px 24px; 
            font-weight: 600;
            font-size: 0.8rem; 
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: #fff;
            color: var(--text-main);
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.01);
        }
        .category-filter .btn:hover {
            background: #f8fafc;
            border-color: rgba(15, 23, 42, 0.2);
            transform: translateY(-1px);
        }
        .category-filter .btn.active { 
            background: linear-gradient(145deg, #0f172a 0%, #020617 100%);
            color: white; 
            border-color: var(--secondary-dark);
            box-shadow: 0 8px 16px rgba(2, 6, 23, 0.15);
        }
        
        /* Buttons Action di Card */
        .btn-buy { 
            border-radius: 10px; 
            font-weight: 700; 
            font-size: 0.75rem; 
            letter-spacing: 0.5px;
            padding: 10px 5px;
            transition: all 0.2s ease;
        }
        .btn-buy-dark {
            background: var(--primary-dark);
            color: #ffffff;
            border: none;
        }
        .btn-buy-dark:hover {
            background: var(--secondary-dark);
            transform: scale(1.02);
        }
    </style>
</head>
<body>

    <div class="promo-ticker text-center">
        <div class="container">
            <i class="bi bi-lightning-fill text-warning me-1"></i> FREE SHIPPING ON ORDERS OVER IDR 500K &bull; NEW STOCK DROPPED <i class="bi bi-lightning-fill text-warning ms-1"></i>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-premium shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">CIRBON <span style="color: var(--accent-blue)">DENIM</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link px-3 text-uppercase fw-bold text-white-50" style="font-size: 0.75rem; letter-spacing: 1px;" href="{{ route('home') }}">Katalog</a></li>
                </ul>

                <form action="{{ route('home') }}" method="GET" class="d-flex ms-auto me-3 my-2 my-lg-0" style="max-width: 260px;">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control search-input text-start px-3" placeholder="Cari artikel favoritmu..." value="{{ request('search') }}">
                        <button class="btn btn-primary btn-search px-3" type="submit"><i class="bi bi-search" style="font-size: 0.8rem;"></i></button>
                    </div>
                </form>

                <ul class="navbar-nav align-items-center">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link px-3 position-relative" href="{{ route('keranjang') }}">
                                <i class="bi bi-bag fs-5 text-white"></i>
                                <span class="position-absolute top-2 start-75 translate-middle badge rounded-pill bg-danger" style="font-size: 9px;">!</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown ps-2">
                            <a class="nav-link dropdown-toggle btn btn-outline-light btn-sm rounded-3 px-3 py-1.5" href="#" data-bs-toggle="dropdown" style="font-size: 0.75rem; border-color: rgba(255,255,255,0.2);">
                                <i class="bi bi-person-fill me-1"></i> {{ Auth::user()->nama }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" style="border-radius: 12px; background: #ffffff;">
                                <li><a class="dropdown-item py-2 rounded-3 text-dark small fw-medium" href="{{ route('profile') }}"><i class="bi bi-sliders me-2"></i> Profil Saya</a></li>
                                @if(Auth::user()->role == 'admin')
                                    <li><a class="dropdown-item text-primary fw-bold py-2 rounded-3 small" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Panel Admin</a></li>
                                @endif
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">@csrf
                                        <button type="submit" class="dropdown-item text-danger py-2 rounded-3 small fw-medium"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link px-3 text-uppercase fw-bold text-white small" style="font-size: 0.75rem;">Login</a></li>
                        <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-primary btn-sm px-4 ms-2 rounded-3 text-uppercase fw-bold" style="font-size: 0.7rem; background: var(--accent-blue); border: none;">Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section d-flex align-items-center">
        <div class="container">
            <span class="badge px-3 py-2 mb-4 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 3px; background: var(--accent-blue);">Premium Drop 2026</span>
            <h1 class="display-3 mb-3 text-uppercase">RAW DENIM &<br>VINTAGE GOODS</h1>
            <p class="lead mb-5 opacity-75 mx-auto fs-6" style="max-width: 600px; line-height: 1.6;">Dibuat dengan presisi tinggi menghasilkan kualitas ketahanan denim maksimal. Temukan karakter asli serumu di sini.</p>
            <a href="#katalog" class="btn btn-explore shadow-sm">EXPLORE COLLECTION</a>
        </div>
    </header>

    <section class="about-section">
        <div class="container">
            <div class="about-card shadow-sm">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="about-img-frame mx-auto text-center" style="max-width: 440px;">
                            <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?auto=format&fit=crop&w=800&q=80" alt="About" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5">
                        <span class="about-badge text-uppercase">The Heritage</span>
                        <h2 class="fw-800 mb-4 text-uppercase" style="font-size: 2.2rem; line-height: 1.2; font-weight: 800;">LOCAL PRIDE,<br>GLOBAL QUALITY.</h2>
                        <p class="text-muted mb-4 small" style="line-height: 1.9;">Berawal dari kecintaan terhadap karakter raw denim, <strong>Wingman Denim</strong> hadir sebagai wadah gairah fashion lokal. Kami percaya setiap denim punya cerita, dan setiap kerutan (fades) alami adalah saksi bisu dari petualangan hebat pemakainya.</p>
                        <p class="text-muted mb-4 small" style="line-height: 1.9;">Kami mengkurasi material heavy-duty terbaik serta deretan koleksi premium pilihan demi memastikan penampilan lu selalu berkarakter dan tangguh di jalanan.</p>
                        <div class="row pt-3 text-center text-lg-start g-3">
                            <div class="col-4 border-end"> <h4 class="fw-bold mb-0" style="font-size: 1.3rem; font-weight:700;">100%</h4> <small class="text-muted text-uppercase" style="font-size: 8px; letter-spacing: 1px;">Authentic</small> </div>
                            <div class="col-4 border-end"> <h4 class="fw-bold mb-0" style="font-size: 1.3rem; font-weight:700;">Premium</h4> <small class="text-muted text-uppercase" style="font-size: 8px; letter-spacing: 1px;">Materials</small> </div>
                            <div class="col-4"> <h4 class="fw-bold mb-0" style="font-size: 1.3rem; font-weight:700;">Local</h4> <small class="text-muted text-uppercase" style="font-size: 8px; letter-spacing: 1px;">Craftmanship</small> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 border-top border-bottom" style="background: rgba(255,255,255,0.4);">
        <div class="container py-4">
            <div class="mb-5 text-center text-md-start">
                <p class="text-uppercase mb-1 fw-bold" style="letter-spacing: 3px; font-size: 0.65rem; color: var(--accent-blue);">Most Wanted Item</p>
                <h3 class="fw-bold m-0 text-uppercase" style="letter-spacing: -0.5px; font-weight: 800;">BEST SELLER PIECES</h3>
            </div>
            <div class="row g-3 g-md-4">
                @foreach($produk->take(4) as $p)
                <div class="col-6 col-md-3">
                    <div class="card premium-card h-100 shadow-sm">
                        <span class="card-badge bg-dark text-white">BEST SELLER</span>
                        <div class="premium-img-wrapper">
                            <a href="{{ route('produk.detail', $p->id) }}">
                                <img src="{{ asset('images/' . $p->poto) }}" alt="{{ $p->nama }}">
                            </a>
                        </div>
                        <div class="card-body p-3 text-center d-flex flex-column">
                            <h6 class="fw-bold mb-1 text-dark text-truncate" style="font-size: 0.85rem;">{{ $p->nama }}</h6>
                            <p class="text-muted mb-3 small fw-bold">IDR {{ number_format($p->harga, 0, ',', '.') }}</p>
                            <form action="{{ route('keranjang.tambah', $p->id) }}" method="POST" class="mt-auto">@csrf
                                <button type="submit" class="btn btn-buy btn-buy-dark w-100 fw-bold">QUICK ADD +</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="katalog" class="py-5 bg-white">
        <div class="container mt-4">
            <div class="text-center mb-5">
                <p class="text-muted text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.6rem;">Cari Artikel</p>
                <h4 class="fw-bold mb-4 text-uppercase" style="font-weight: 800;">PILIH KATEGORI PRODUK</h4>
                
                <div class="category-filter d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('home') }}" class="btn {{ !request('kategori') ? 'active' : '' }}">Semua Koleksi</a>
                    <a href="{{ route('home', ['kategori' => 'denim']) }}" class="btn {{ request('kategori') == 'denim' ? 'active' : '' }}">denim</a>
                    <a href="{{ route('home', ['kategori' => 'Jacket']) }}" class="btn {{ request('kategori') == 'Jacket' ? 'active' : '' }}">Jacket</a>
                    <a href="{{ route('home', ['kategori' => 'Shirt']) }}" class="btn {{ request('kategori') == 'Shirt' ? 'active' : '' }}">Shirt</a>
                    <a href="{{ route('home', ['kategori' => 'T-Shirt']) }}" class="btn {{ request('kategori') == 'T-Shirt' ? 'active' : '' }}">T-Shirt</a>
                </div>
            </div>

            <div class="row g-3 g-md-4">
                @forelse($produk as $p)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card premium-card h-100 shadow-sm">
                        
                        @if($p->stok > 0 && $p->stok <= 5)
                            <span class="card-badge bg-danger text-white">LAST PIECE</span>
                        @endif

                        <div class="premium-img-wrapper">
                            <a href="{{ route('produk.detail', $p->id) }}">
                                <img src="{{ asset('images/' . $p->poto) }}" alt="{{ $p->nama }}">
                            </a>
                        </div>
                        <div class="card-body p-3 d-flex flex-column text-center">
                            <small class="text-muted text-uppercase fw-bold mb-2 d-block" style="font-size: 8px; letter-spacing: 0.5px;">{{ $p->kategori }}</small>
                            <h6 class="fw-bold mb-2 text-dark text-truncate" style="font-size: 0.85rem;">{{ $p->nama }}</h6>
                            <p class="fw-bold mb-3 small" style="color: var(--accent-blue);">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                            <div class="mt-auto">
                                @if($p->stok > 0)
                                    <form action="{{ route('keranjang.tambah', $p->id) }}" method="POST" class="m-0">@csrf
                                        <button type="submit" class="btn btn-outline-dark btn-buy w-100 text-uppercase" style="border-radius: 10px;">BELI SEKARANG</button>
                                    </form>
                                @else
                                    <button class="btn btn-light btn-buy w-100 text-muted border" style="border-radius: 10px;" disabled>SOLD OUT</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-exclamation-circle text-muted fs-2 mb-2 d-block"></i>
                    <p class="text-muted small">Produk yang lu cari saat ini belum tersedia, bre.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="text-white pt-5 pb-4" style="background: #0b0f19; border-top: 1px solid rgba(255,255,255,0.05)">
        <div class="container">
            <div class="row g-4 text-center text-md-start mb-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-uppercase mb-3">CIRBON <span style="color: var(--accent-blue)">DENIM</span></h5>
                    <p class="text-white-50 small" style="max-width: 350px; line-height: 1.6;">Penyedia raw denim berkualitas tinggi dan pakaian modern-vintage dengan kurasi terbaik untuk gaya hidup tangguh.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-uppercase small mb-3" style="letter-spacing: 1px;">Customer Care</h6>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white-50">Cara Pemesanan</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white-50">Lacak Pengiriman</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-uppercase small mb-3" style="letter-spacing: 1px;">Ikuti Kami</h6>
                    <div class="d-flex justify-content-center justify-content-md-start gap-3 fs-5">
                        <a href="https://www.instagram.com/sageseesmore/"  class="text-white opacity-75"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@sagedenim" class="text-white opacity-75"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <hr style="border-top: 1px solid rgba(255,255,255,0.08)">
            <div class="text-center small pt-2 text-white-50">
                <p class="mb-1 fw-bold text-uppercase" style="letter-spacing: 1px;">CIRBON DENIM &copy; 2026</p>
                <p class="mb-0 text-muted" style="font-size: 11px;">Built with passion by Rizky Raehan</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>