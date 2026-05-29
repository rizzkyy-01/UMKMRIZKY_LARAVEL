@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Pelanggan Terdaftar</h2>
            <p class="text-muted small">Kelola data user dan akses login pelanggan DENIM.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">Nama Pelanggan</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">Username</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">No. HP</th>
                            <th class="py-3 text-uppercase small fw-bold text-secondary">Alamat</th>
                            <th class="pe-4 py-3 text-center text-uppercase small fw-bold text-secondary">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semua_pelanggan as $p)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" 
                                         style="width: 40px; height: 40px; font-weight: bold; font-size: 14px;">
                                        {{ strtoupper(substr($p->nama, 0, 1)) }}
                                    </div>
                                    <span class="fw-bold text-dark">{{ $p->nama }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">
                                    @ {{ $p->username }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $p->hp }}</td>
                            <td class="text-muted small">{{ $p->alamat }}</td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('admin.pelanggan.reset', $p->id) }}" 
                                   class="btn btn-sm btn-warning rounded-3 px-3 fw-bold shadow-sm"
                                   onclick="return confirm('Reset password pelanggan ini?')">
                                    <i class="bi bi-key-fill me-1"></i> Reset Pass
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
        border-bottom: 1px solid #eee;
    }
    .table tbody tr:hover {
        background-color: #fcfcfc;
    }
</style>
@endsection