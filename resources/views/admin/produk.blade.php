@extends('layouts.admin')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
    }

    .premium-card {
        border-radius: 16px;
        border: none !important;
        background-color: #ffffff;
    }

    /* Styling Tabel Modern */
    .product-table th {
        background-color: #111111 !important;
        color: #ffffff !important;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 14px 12px;
    }

    .product-table td {
        padding: 16px 12px;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #333333;
    }

    /* Efek Hover Baris Tabel */
    .product-table tbody tr {
        transition: background-color 0.2s ease;
    }
    .product-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    /* Thumbnail Produk Custom */
    .prod-img-container {
        width: 55px;
        height: 55px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e3e6f0;
        background-color: #f8f9fa;
    }
    .prod-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Badge Custom Wingman Denim */
    .badge-premium {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 6px;
        letter-spacing: 0.5px;
    }
    
    .badge-cate {
        background-color: #e9ecef;
        color: #495057;
    }

    .badge-size {
        background-color: #111111;
        color: #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Tombol Aksi Minimalis */
    .btn-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-edit-custom {
        border: 1px solid #ffc107;
        color: #ffc107;
        background: transparent;
    }
    .btn-edit-custom:hover {
        background-color: #ffc107;
        color: #fff;
    }
    .btn-delete-custom {
        border: 1px solid #dc3545;
        color: #dc3545;
        background: transparent;
    }
    .btn-delete-custom:hover {
        background-color: #dc3545;
        color: #fff;
    }
</style>

<div class="container-fluid py-3">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-extrabold mb-1 text-dark" style="letter-spacing: -0.5px;">Daftar Produk CIRBON DENIM</h2>
            <p class="text-muted small mb-0">Kelola koleksi artikel denim, ketersediaan ukuran, dan kontrol stok barang lu di sini.</p>
        </div>
        <div>
            <a href="{{ route('admin.tambah_produk') }}" class="btn btn-primary px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2" style="border-radius: 10px; font-size: 0.85rem;">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
        </div>
    </div>

    <div class="card premium-card shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table product-table m-0 align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th style="width: 80px;">Foto</th>
                        <th>Nama Artikel Produk</th>
                        <th>Kategori</th>
                        <th class="text-center">Ukuran</th>
                        <th>Harga Satuan</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semua_produk as $index => $p)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="prod-img-container shadow-xs">
                                @if($p->poto)
                                    <img src="{{ asset('images/' . $p->poto) }}" alt="Foto {{ $p->nama }}">
                                @else
                                    <img src="{{ asset('images/default-denim.jpg') }}" alt="No Image">
                                @endif
                            </div>
                        </td>
                        <td>
                            <div style="max-width: 380px;">
                                <h6 class="fw-bold mb-1 text-dark text-wrap" style="line-height: 1.4; font-size: 0.9rem;">{{ $p->nama }}</h6>
                                <span class="text-muted" style="font-size: 11px; letter-spacing: 0.5px;">ID: #PROD-{{ $p->id }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-premium badge-cate text-uppercase">{{ $p->kategori ?? 'Denim' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-premium badge-size text-uppercase">{{ $p->ukuran ?? 'ALL SIZE' }}</span>
                        </td>
                        <td class="fw-bold text-dark">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if($p->stok <= 5)
                                <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded fw-bold" style="font-size: 11px;">
                                    {{ $p->stok }} pcs (Kritis)
                                </span>
                            @else
                                <span class="fw-semibold text-secondary">{{ $p->stok }} pcs</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.edit_produk', $p->id) }}" class="btn btn-action btn-edit-custom" title="Edit Produk">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.hapus_produk', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel {{ $p->nama }} ini, bre?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action btn-delete-custom" title="Hapus Produk">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-box-seam d-block fs-2 mb-2 text-black-50"></i>
                            Belum ada artikel produk Wingman Denim yang terdaftar, bre.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection