@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Transaksi Masuk</h2>
            <p class="text-muted small">Pantau semua pesanan dan cetak invoice pelanggan Cirbon Denim.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">ID TRX</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">Nama Pelanggan</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">Tanggal Transaksi</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">Total Harga</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">Status Pesanan</th>
                            <th class="pe-4 py-3 text-center text-uppercase small fw-bold text-secondary">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semua_transaksi as $t)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-dark rounded-pill px-3 py-2">
                                    #TRX-{{ $t->id_transaksi }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $t->user->nama }}</div>
                                <small class="text-muted">Customer Terverifikasi</small>
                            </td>
                            <td class="text-secondary">
                                <i class="bi bi-calendar3 me-1"></i> {{ $t->tanggal }}
                            </td>
                            <td>
                                <span class="fw-bold text-primary" style="font-size: 1.1rem;">
                                    Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                                </span>
                            </td>
                            
                            <td>
                                <form action="{{ route('transaksi.updateStatus', $t->id_transaksi) }}" method="POST" class="d-flex align-items-center gap-2 m-0">
                                    @csrf
                                    <select name="status_pesanan" class="form-select form-select-sm shadow-sm" style="width: 120px; border-radius: 6px; cursor: pointer;">
                                        <option value="pending" {{ $t->status_pesanan == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diproses" {{ $t->status_pesanan == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="dikirim" {{ $t->status_pesanan == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="selesai" {{ $t->status_pesanan == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="batal" {{ $t->status_pesanan == 'batal' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary rounded-3 shadow-sm px-3 fw-bold">Update</button>
                                </form>
                            </td>

                            <td class="pe-4 text-center">
                                <a href="{{ route('invoice.cetak', $t->id_transaksi) }}" 
                                   class="btn btn-sm btn-outline-dark border-2 rounded-3 px-3 fw-bold shadow-sm">
                                    <i class="bi bi-printer me-1"></i> Cetak Invoice
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table thead th {
        letter-spacing: 0.5px;
        border-bottom: 1px solid #f0f0f0;
    }
    .table tbody tr:hover {
        background-color: #fbfbfb;
        transition: 0.2s;
    }
    .btn-outline-dark:hover {
        background-color: #1a1a1a;
        color: #fff;
    }
</style>
@endsection