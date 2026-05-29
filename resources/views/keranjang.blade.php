<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Wingman Denim</title>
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

        /* Glassmorphism Navbar (Serasi dengan Katalog) */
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

        /* Container Layout Premium */
        .premium-card {
            background: #ffffff;
            border-radius: 20px !important;
            border: none !important;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03) !important;
            padding: 1.5rem;
        }

        /* Custom Table Design */
        .table-premium {
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        .table-premium thead th {
            background-color: transparent;
            border: none;
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 5px;
        }
        .table-premium tbody tr {
            background-color: #f8fafc;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .table-premium tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(15, 23, 42, 0.04);
        }
        .table-premium tbody td {
            border: none;
            padding: 16px;
        }
        .table-premium tbody tr td:first-child {
            border-top-left-radius: 14px;
            border-bottom-left-radius: 14px;
        }
        .table-premium tbody tr td:last-child {
            border-top-right-radius: 14px;
            border-bottom-right-radius: 14px;
        }

        /* Form Controls Premium */
        .form-select-premium {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.85rem;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background-color: #f8fafc;
            color: var(--text-main);
            font-weight: 500;
            transition: all 0.3s;
        }
        .form-select-premium:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            background-color: #ffffff;
        }

        /* Buttons Style */
        .btn-action {
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 11px 20px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-action-dark {
            background: linear-gradient(145deg, #0f172a 0%, #020617 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 4px 12px rgba(2, 6, 23, 0.15);
        }
        .btn-action-dark:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 6, 23, 0.25);
            color: #ffffff;
        }
        .btn-action-outline {
            border: 1px solid rgba(15, 23, 42, 0.15);
            background: #ffffff;
            color: var(--text-main);
        }
        .btn-action-outline:hover {
            background: #f8fafc;
            border-color: var(--primary-dark);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-premium shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">WINGMAN <span style="color: var(--accent-blue)">DENIM</span></a>
        </div>
    </nav>

    <div class="container my-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-800 m-0 text-uppercase" style="font-weight: 800; letter-spacing: -0.5px;">Keranjang Belanja</h3>
            <a href="{{ route('home') }}" class="text-decoration-none text-muted small fw-bold btn-action btn-action-outline py-2 px-3">
                <i class="bi bi-chevron-left me-1"></i> Kembali ke Katalog
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 14px; background-color: #ecfdf5; color: #065f46;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
                    <span class="small fw-semibold">{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card premium-card">
                    <div class="card-body p-0">
                        @if(session('cart') && count(session('cart')) > 0)
                            <div class="table-responsive">
                                <table class="table table-premium align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 45%;">Produk</th>
                                            <th>Harga</th>
                                            <th>Kuantitas</th>
                                            <th>Subtotal</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total = 0 @endphp
                                        @foreach(session('cart') as $id => $details)
                                            @php $total += $details['harga'] * $details['jumlah'] @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('images/' . $details['poto']) }}" width="65" height="75" class="rounded-3 me-3 shadow-sm" style="object-fit: cover;">
                                                        <div>
                                                            <span class="fw-bold d-block text-dark small">{{ $details['nama'] }}</span>
                                                            <span class="text-muted" style="font-size: 11px;">Artikel Premium</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="small fw-semibold text-secondary">Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                                <td>
                                                    <span class="badge bg-white border text-dark px-3 py-2 rounded-3 small fw-bold">{{ $details['jumlah'] }}</span>
                                                </td>
                                                <td class="small fw-bold text-dark">Rp {{ number_format($details['harga'] * $details['jumlah'], 0, ',', '.') }}</td>
                                                <td class="text-center">
                                                    <a href="{{ route('keranjang.hapus', $id) }}" class="btn btn-sm btn-outline-danger border-0 p-2 rounded-3" style="background-color: rgba(239, 68, 68, 0.05);">
                                                        <i class="bi bi-trash3-fill fs-6"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 border-top pt-4">
                                <a href="{{ route('home') }}" class="btn btn-action btn-action-outline">
                                    <i class="bi bi-arrow-left me-2"></i> Lanjut Belanja
                                </a>
                            </div>

                        @else
                            <div class="text-center py-5 my-3">
                                <div class="mb-4 d-inline-block p-4 rounded-circle" style="background: #f1f5f9;">
                                    <i class="bi bi-bag-x display-3 text-muted opacity-50"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">Keranjang kamu masih kosong, bre.</h5>
                                <p class="text-muted small mb-4 mx-auto" style="max-width: 300px;">Yuk balik ke katalog utama buat nyari artikel raw denim atau goods thrift terbaik favorit lu.</p>
                                <a href="{{ route('home') }}" class="btn btn-action btn-action-dark px-4">Mulai Belanja</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if(session('cart') && count(session('cart')) > 0)
            <div class="col-lg-4">
                <div class="card premium-card">
                    <div class="card-body p-2">
                        <h5 class="fw-bold mb-4 text-uppercase small tracking-wide" style="letter-spacing: 0.5px; color: #64748b;">Ringkasan Pesanan</h5>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4 bg-light p-3 rounded-4">
                            <span class="small text-muted fw-medium">Total Tagihan:</span>
                            <span class="fw-800 fs-5 style-amount fw-bold" style="color: var(--accent-blue);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <hr class="my-4 opacity-50">
                        
                        <form action="{{ route('checkout') }}" method="POST" class="m-0">
                            @csrf
                            <div class="mb-3">
                                <label class="small fw-bold text-dark mb-2 d-block"><i class="bi bi-truck me-1 text-muted"></i> Pilihan Pengiriman:</label>
                                <select class="form-select form-select-premium" name="pengiriman" required>
                                    <option value="JNE">JNE - Reguler Service</option>
                                    <option value="JNT">J&T - Express Service</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label class="small fw-bold text-dark mb-2 d-block"><i class="bi bi-credit-card me-1 text-muted"></i> Metode Pembayaran:</label>
                                <select class="form-select form-select-premium" name="pembayaran" required>
                                    <option value="Transfer Bank">Transfer Bank (BCA / Mandiri)</option>
                                    <option value="E-Wallet">E-Wallet (Dana / OVO / QRIS)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-action btn-action-dark w-100 py-3 text-uppercase">PROSES CHECKOUT <i class="bi bi-arrow-right-short ms-1"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>