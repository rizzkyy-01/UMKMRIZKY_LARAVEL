@extends('layouts.admin')

@section('content')
<style>
    /* Custom Styling Premium Dashboard */
    body {
        background-color: #f4f6f9;
    }
    
    .card-dashboard {
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        border: none !important;
        position: relative;
        overflow: hidden;
    }

    .card-dashboard:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12) !important;
    }

    /* Gradient Backgrounds untuk Kesan Mahal */
    .bg-gradient-dark {
        background: linear-gradient(135deg, #1e1e24 0%, #111111 100%);
    }
    .bg-gradient-blue {
        background: linear-gradient(135deg, #2c3e50 0%, #0d6efd 100%);
    }
    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .bg-gradient-purple {
        background: linear-gradient(135deg, #654ea3 0%, #eaafc8 100%);
    }

    .icon-box {
        background: rgba(255, 255, 255, 0.15);
        padding: 16px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    .welcome-card {
        background: #ffffff;
        border-radius: 16px;
        border-left: 6px solid #111111;
    }

    .date-badge {
        background: #111111;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    /* Table & List Styling */
    .premium-table th {
        background-color: #111111 !important;
        color: #ffffff !important;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px;
    }
    
    .premium-table td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .product-alert-item {
        border-radius: 12px;
        transition: all 0.3s;
        background: #fff;
    }
    
    .product-alert-item:hover {
        background: #f8f9fa;
    }

    /* Badge Status Premium */
    .status-badge {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 50px;
        letter-spacing: 0.5px;
        text-align: center;
    }
</style>

<div class="container-fluid py-3">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-extrabold mb-1 text-dark" style="letter-spacing: -0.5px;">Dashboard Overview</h2>
            <p class="text-muted small mb-0">Sistem manajemen dan performa toko Denim CIRBON.</p>
        </div>
        <div>
            <div class="date-badge shadow-sm text-center text-uppercase">
                <i class="bi bi-calendar3 me-2 text-warning"></i> {{ date('d F Y') }}
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card welcome-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-auto d-none d-md-block text-center mb-3 mb-md-0">
                            <div class="bg-light p-3 rounded-circle d-inline-block">
                                <i class="bi bi-shield-check text-dark display-6"></i>
                            </div>
                        </div>
                        <div class="col-md ps-md-4">
                            <h4 class="fw-bold m-0 mb-1">Selamat Datang Kembali, Admin</h4>
                            <p class="text-muted mb-0 small" style="line-height: 1.5;">
                                Semua sistem inti berjalan stabil. Kendalikan penuh inventaris denim, verifikasi transaksi masuk, dan pantau grafik pertumbuhan toko lu di sini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6 col-lg-3 mb-4">
            <div class="card card-dashboard shadow-sm bg-gradient-dark text-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="text-uppercase mb-2 small opacity-75 fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Omset Masuk</h6>
                            <h3 class="mb-0 fw-bold">Rp {{ number_format($omset_masuk, 0, ',', '.') }}</h3>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-wallet2 fs-3 text-warning"></i>
                        </div>
                    </div>
                    <small class="text-white-50" style="font-size: 11px;"><i class="bi bi-arrow-up-short"></i> Nominal dari transaksi sukses</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3 mb-4">
            <div class="card card-dashboard shadow-sm bg-gradient-blue text-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="text-uppercase mb-2 small opacity-75 fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Katalog Artikel</h6>
                            <h3 class="mb-0 fw-bold">{{ $total_produk }}</h3>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>
                    </div>
                    <small class="text-white-50" style="font-size: 11px;"><i class="bi bi-check-circle-fill"></i> Siap dipasarkan</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3 mb-4">
            <div class="card card-dashboard shadow-sm bg-gradient-green text-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="text-uppercase mb-2 small opacity-75 fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Pesanan Sukses</h6>
                            <h3 class="mb-0 fw-bold">{{ $total_pesanan_sukses }}</h3>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-cart-check fs-3"></i>
                        </div>
                    </div>
                    <small class="text-white-50" style="font-size: 11px;"><i class="bi bi-lightning-fill text-warning"></i> Total pesanan lunas</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3 mb-4">
            <div class="card card-dashboard shadow-sm bg-gradient-purple text-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="text-uppercase mb-2 small opacity-75 fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Member Terdaftar</h6>
                            <h3 class="mb-0 fw-bold">{{ $total_pelanggan }}</h3>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                    </div>
                    <small class="text-white-50" style="font-size: 11px;"><i class="bi bi-graph-up"></i> Terus bertambah</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i> Transaksi Terbaru</h5>
                    <a href="{{ route('admin.transaksi') }}" class="btn btn-dark btn-sm rounded-0 px-3" style="font-size: 11px; font-weight: 700; text-decoration: none;">LIHAT SEMUA</a>
                </div>
                <div class="table-responsive">
                    <table class="table premium-table table-hover m-0 align-middle">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi_terbaru as $tx)
                                <tr>
                                    <td class="fw-bold">#{{ $tx->kode_transaksi ?? 'WD-' . $tx->id }}</td>
                                    <td>{{ $tx->user->nama ?? 'Pelanggan Toko' }}</td>
                                    <td>
                                        @php
                                            $status_pesanan = strtolower($tx->status_pesanan ?? $tx->status ?? 'pending');
                                        @endphp

                                        @if($status_pesanan == 'selesai')
                                            <span class="status-badge" style="background-color: #bbf7d0; color: #15803d;">SELESAI</span>
                                        @elseif($status_pesanan == 'diproses')
                                            <span class="status-badge" style="background-color: #bae6fd; color: #0369a1;">DIPROSES</span>
                                        @elseif($status_pesanan == 'dikirim')
                                            <span class="status-badge" style="background-color: #fed7aa; color: #c2410c;">DIKIRIM</span>
                                        @elseif($status_pesanan == 'batal')
                                            <span class="status-badge" style="background-color: #ffe4e6; color: #b91c1c;">BATAL</span>
                                        @else
                                            <span class="status-badge" style="background-color: #fef08a; color: #854d0e;">PENDING</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.transaksi') }}" class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1" style="font-size: 11px; text-decoration: none;">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">Belum ada transaksi masuk di database, boy.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold m-0 text-dark"><i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i> Stok Menipis</h5>
                </div>
                <div class="card-body pt-0 px-3 pb-3">
                    <div class="d-flex flex-column gap-2">
                        
                        @forelse($stok_menipis as $p)
                            <div class="p-3 product-alert-item border d-flex justify-content-between align-items-center shadow-xs">
                                <div class="text-truncate me-2">
                                    <h6 class="fw-bold mb-0 small text-truncate">{{ $p->nama }}</h6>
                                    <small class="text-muted" style="font-size: 11px;">Kategori: {{ $p->kategori }} | Size: {{ $p->ukuran }}</small>
                                </div>
                                <span class="badge {{ $p->stok <= 2 ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill px-2.5 py-1.5 fw-bold" style="font-size: 11px;">
                                    Sisa {{ $p->stok }}
                                </span>
                            </div>
                        @empty
                            <div class="p-4 text-center text-muted small border border-dashed rounded-3">
                                <i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i>
                                Semua stok artikel denim aman terkendali, 
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection