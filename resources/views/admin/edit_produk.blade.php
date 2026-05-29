@extends('layouts.admin')

@section('content')
<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm border-0 rounded-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark">Edit Produk: <span class="text-secondary">{{ $produk->nama }}</span></h5>
                    <span class="badge bg-dark px-3 py-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">ID: #{{ $produk->id }}</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.update_produk', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Nama Produk</label>
                            <input type="text" name="nama" class="form-control rounded-3 py-2" value="{{ old('nama', $produk->nama) }}" placeholder="Contoh: Sage Origins: Goldmane 14oz" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control rounded-3 py-2" value="{{ old('harga', $produk->harga) }}" placeholder="Masukkan nominal harga" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Stok Barang</label>
                                <input type="number" name="stok" class="form-control rounded-3 py-2" value="{{ old('stok', $produk->stok) }}" placeholder="Jumlah stok" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Kategori Produk</label>
                                <select name="kategori" class="form-select rounded-3 py-2" required>
                                    <option value="Denim" {{ (old('kategori', $produk->kategori) == 'Denim') ? 'selected' : '' }}>Denim / Jeans</option>
                                    <option value="Jacket" {{ (old('kategori', $produk->kategori) == 'Jacket') ? 'selected' : '' }}>Jacket</option>
                                    <option value="T-Shirt" {{ (old('kategori', $produk->kategori) == 'T-Shirt') ? 'selected' : '' }}>T-Shirt</option>
                                    <option value="Shirts" {{ (old('kategori', $produk->kategori) == 'Shirts') ? 'selected' : '' }}>Shirts</option>
                                    <option value="Thrift" {{ (old('kategori', $produk->kategori) == 'Thrift') ? 'selected' : '' }}>Thrift Items</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Ukuran (Size)</label>
                                <select name="ukuran" class="form-select rounded-3 py-2" required>
                                    <optgroup label="Pakaian (Baju/Jaket)">
                                        <option value="S" {{ (old('ukuran', $produk->ukuran) == 'S') ? 'selected' : '' }}>Small (S)</option>
                                        <option value="M" {{ (old('ukuran', $produk->ukuran) == 'M') ? 'selected' : '' }}>Medium (M)</option>
                                        <option value="L" {{ (old('ukuran', $produk->ukuran) == 'L') ? 'selected' : '' }}>Large (L)</option>
                                        <option value="XL" {{ (old('ukuran', $produk->ukuran) == 'XL') ? 'selected' : '' }}>X-Large (XL)</option>
                                    </optgroup>
                                    <optgroup label="Celana (Inches)">
                                        <option value="28" {{ (old('ukuran', $produk->ukuran) == '28') ? 'selected' : '' }}>28</option>
                                        <option value="30" {{ (old('ukuran', $produk->ukuran) == '30') ? 'selected' : '' }}>30</option>
                                        <option value="32" {{ (old('ukuran', $produk->ukuran) == '32') ? 'selected' : '' }}>32</option>
                                        <option value="34" {{ (old('ukuran', $produk->ukuran) == '34') ? 'selected' : '' }}>34</option>
                                        <option value="36" {{ (old('ukuran', $produk->ukuran) == '36') ? 'selected' : '' }}>36</option>
                                    </optgroup>
                                    <option value="All Size" {{ (old('ukuran', $produk->ukuran) == 'All Size') ? 'selected' : '' }}>All Size</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Deskripsi Produk</label>
                            <textarea name="deskripsi" class="form-control rounded-3" rows="4" placeholder="Tulis spesifikasi denim, cuttingan, atau detail artikel di sini...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Foto Produk</label>
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <div class="text-center">
                                        <small class="text-muted d-block mb-2 fw-semibold">Foto Saat Ini:</small>
                                        @if($produk->poto)
                                            <img src="{{ asset('images/' . $produk->poto) }}" width="110" height="110" class="rounded shadow-sm border style-img" style="object-fit: cover;">
                                        @else
                                            <div class="bg-secondary-subtle rounded d-flex align-items-center justify-content-center border" style="width: 110px; height: 110px;">
                                                <span class="text-muted small">No Image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" name="poto" class="form-control">
                                        <div class="form-text mt-2 text-secondary" style="font-size: 11px;">Format: JPG, JPEG, PNG. Kosongkan jika tidak ingin mengubah foto artikel, bre.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4" style="border-color: #eaecf0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.produk') }}" class="btn btn-light px-4 border text-secondary fw-semibold rounded-3">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-dark px-4 fw-bold shadow-sm rounded-3" style="letter-spacing: 0.5px;">
                                <i class="bi bi-check-circle me-2"></i> UPDATE ARTIKEL
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection