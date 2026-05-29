<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Saya - Wingman Denim</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ECEFF4;
            color: #1e293b;
        }

        /* Navbar Custom */
        .navbar-premium {
            background: rgba(11, 15, 25, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* MEMBERSHIP CARD STYLING */
        .membership-card {
            background: linear-gradient(145deg, #0f172a 0%, #020617 100%);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            color: #ffffff;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.3s ease;
        }

        .membership-card:hover {
            transform: translateY(-5px);
        }

        .membership-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 60%);
            transform: rotate(45deg);
            z-index: 0;
        }

        .membership-content {
            position: relative;
            z-index: 1;
        }

        .member-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(5px);
        }

        .member-name {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.2rem;
            line-height: 1.2;
        }

        .member-username {
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 2rem;
        }

        .form-dark .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-dark .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .form-dark label {
            color: #cbd5e1;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .btn-update {
            background: #ffffff;
            color: #0f172a;
            font-weight: 700;
            border-radius: 12px;
            padding: 0.8rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            background: #f8fafc;
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
        }

        /* TRANSACTION HISTORY */
        .history-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: none;
            height: 100%;
        }

        .history-title {
            font-weight: 800;
            font-size: 1.25rem;
            color: #0f172a;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .premium-table th {
            background-color: transparent !important;
            color: #64748b !important;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #f1f5f9;
            padding: 1rem;
        }

        .premium-table td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .trx-badge {
            background: #f1f5f9;
            color: #475569;
            padding: 6px 12px;
            border-radius: 8px;
            font-family: monospace;
            font-weight: 700;
            font-size: 0.85rem;
        }
        
        /* Badge Status Kustom */
        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .btn-invoice {
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.4rem 1rem;
            transition: all 0.2s;
        }

        .btn-invoice:hover {
            background: #0f172a;
            color: #ffffff;
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-premium mb-5 py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-heptagon-half me-2"></i> WINGMAN DENIM
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold" style="background: #ef4444; border:none;">
                    <i class="bi bi-power me-1"></i> LOGOUT
                </button>
            </form>
        </div>
    </nav>

    <div class="container mb-5">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4 align-items-stretch">
            
            <div class="col-lg-4">
                <div class="membership-card h-100">
                    <div class="membership-content">
                        <div class="member-badge">
                            <i class="bi bi-star-fill text-warning me-1"></i> VIP Crew
                        </div>
                        
                        <h2 class="member-name">{{ Auth::user()->nama ?? 'Crew Member' }}</h2>
                        <p class="member-username">@{{ Auth::user()->username ?? 'username' }}</p>

                        <form class="form-dark mt-4" action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="fw-bold"><i class="bi bi-person me-1"></i> Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="{{ Auth::user()->nama }}" placeholder="Nama Anda" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold"><i class="bi bi-at me-1"></i> Username</label>
                                <input type="text" class="form-control opacity-75" value="{{ Auth::user()->username }}" readonly style="cursor: not-allowed;">
                            </div>
                            <div class="mb-4">
                                <label class="fw-bold"><i class="bi bi-telephone me-1"></i> Nomor HP / WA</label>
                                <input type="text" name="hp" class="form-control" value="{{ Auth::user()->hp }}" placeholder="08xxxxxx">
                            </div>
                            <button type="submit" class="btn btn-update w-100">
                                <i class="bi bi-floppy me-2"></i> SIMPAN PERUBAHAN
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="history-card">
                    <h5 class="history-title">
                        <i class="bi bi-bag-check-fill text-primary me-2 fs-4"></i> Riwayat Belanja
                    </h5>
                    
                    <div class="table-responsive">
                        <table class="table premium-table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kode TRX</th>
                                    <th>Tanggal Order</th>
                                    <th>Total Pembayaran</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $r)
                                <tr>
                                    <td>
                                        <span class="trx-badge">#TRX-{{ $r->id_transaksi }}</span>
                                    </td>
                                    <td class="text-secondary">
                                        <i class="bi bi-calendar2-week me-1"></i> {{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="fw-bold" style="color: #0f172a;">
                                        Rp {{ number_format($r->total_harga, 0, ',', '.') }}
                                    </td>
                                    
                                    <td>
                                        @if($r->status_pesanan == 'pending')
                                            <span class="status-badge" style="background-color: #fef08a; color: #854d0e;">
                                                <i class="bi bi-clock-history me-1"></i> Pending
                                            </span>
                                        @elseif($r->status_pesanan == 'diproses')
                                            <span class="status-badge" style="background-color: #bae6fd; color: #0369a1;">
                                                <i class="bi bi-box-seam me-1"></i> Diproses
                                            </span>
                                        @elseif($r->status_pesanan == 'dikirim')
                                            <span class="status-badge" style="background-color: #fed7aa; color: #c2410c;">
                                                <i class="bi bi-truck me-1"></i> Dikirim
                                            </span>
                                        @elseif($r->status_pesanan == 'selesai')
                                            <span class="status-badge" style="background-color: #bbf7d0; color: #15803d;">
                                                <i class="bi bi-check2-circle me-1"></i> Selesai
                                            </span>
                                        @elseif($r->status_pesanan == 'batal')
                                            <span class="status-badge" style="background-color: #ffe4e6; color: #b91c1c;">
                                                <i class="bi bi-x-circle me-1"></i> Dibatalkan
                                            </span>
                                        @else
                                            <span class="status-badge bg-light text-secondary">
                                                {{ ucfirst($r->status_pesanan) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2 align-items-center">
                                            @php
                                                // 1. Parsing string 'tanggal' jadi Carbon Object
                                                $waktu_tx = \Carbon\Carbon::parse($r->tanggal); 
                                                
                                                // 2. Cek validasi: wajib statusnya 'pending' DAN umurnya belum lewat 24 jam (1 hari)
                                                $bisa_dibatalkan = ($r->status_pesanan == 'pending') && (now()->diffInHours($waktu_tx) < 24);
                                            @endphp

                                            @if($bisa_dibatalkan)
                                                <form action="{{ route('transaksi.batal', $r->id_transaksi) }}" method="POST" onsubmit="return confirm('Yakin mau ngebatalin pesanan ini, bray?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-invoice" style="background-color: #ef4444; border: none; color: white;">
                                                        <i class="bi bi-x-circle me-1"></i> BATALKAN
                                                    </button>
                                                </form>
                                            @endif

                                            @if($r->status_pesanan != 'batal')
                                                <a href="{{ route('invoice.cetak', $r->id_transaksi) }}" class="btn btn-outline-dark btn-invoice">
                                                    <i class="bi bi-receipt me-1"></i> INVOICE
                                                </a>
                                            @else
                                                <button class="btn btn-light btn-invoice opacity-50" disabled style="cursor: not-allowed; border: 1px solid #cbd5e1;">
                                                    <i class="bi bi-receipt-cutoff me-1"></i> ANGUS
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted d-flex flex-column align-items-center">
                                            <i class="bi bi-bag-x fs-1 mb-2 opacity-50"></i>
                                            <span class="fw-medium">Belum ada riwayat transaksi.</span>
                                            <small class="opacity-75">Yuk, mulai belanja artikel denim favorit lu!</small>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>