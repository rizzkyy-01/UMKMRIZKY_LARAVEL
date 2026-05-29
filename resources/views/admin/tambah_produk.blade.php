<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Wingman Denim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <span class="navbar-brand fw-bold">Admin Wingman</span>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold">Tambah Produk Baru</h5>
                    </div>
                    <div class="card-body p-4">
                    <form action="{{ route('admin.simpan_produk') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Produk</label>
                                <input type="text" name="nama" class="form-control rounded-3" value="{{ old('nama') }}" placeholder="Contoh: Jaket Wingman 15oz" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control rounded-3" value="{{ old('harga') }}" placeholder="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Stok Barang</label>
                                    <input type="number" name="stok" class="form-control rounded-3" value="{{ old('stok') }}" placeholder="0" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Kategori Produk</label>
                                    <select name="kategori" class="form-select rounded-3" required>
                                        <option value="">Pilih Kategori...</option>
                                        <option value="Denim" {{ old('kategori') == 'Denim' ? 'selected' : '' }}>Denim</option>
                                        <option value="Jacket" {{ old('kategori') == 'Jacket' ? 'selected' : '' }}>Jacket</option>
                                        <option value="T-Shirt" {{ old('kategori') == 'T-Shirt' ? 'selected' : '' }}>T-Shirt</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Ukuran (Size)</label>
                                    <select name="ukuran" class="form-select rounded-3" required>
                                        <option value="">Pilih Ukuran...</option>
                                        <optgroup label="Pakaian (Baju/Jaket)">
                                            <option value="S" {{ old('ukuran') == 'S' ? 'selected' : '' }}>Small (S)</option>
                                            <option value="M" {{ old('ukuran') == 'M' ? 'selected' : '' }}>Medium (M)</option>
                                            <option value="L" {{ old('ukuran') == 'L' ? 'selected' : '' }}>Large (L)</option>
                                            <option value="XL" {{ old('ukuran') == 'XL' ? 'selected' : '' }}>X-Large (XL)</option>
                                        </optgroup>
                                        <optgroup label="Celana (Inches)">
                                            <option value="28" {{ old('ukuran') == '28' ? 'selected' : '' }}>28</option>
                                            <option value="30" {{ old('ukuran') == '30' ? 'selected' : '' }}>30</option>
                                            <option value="32" {{ old('ukuran') == '32' ? 'selected' : '' }}>32</option>
                                            <option value="34" {{ old('ukuran') == '34' ? 'selected' : '' }}>34</option>
                                        </optgroup>
                                        <option value="All Size" {{ old('ukuran') == 'All Size' ? 'selected' : '' }}>All Size</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Deskripsi Produk</label>
                                <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Jelaskan detail material dan keunggulan produk...">{{ old('deskripsi') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Foto Produk</label>
                                <div class="p-3 border rounded-3 bg-light">
                                    <input type="file" name="poto" class="form-control" required>
                                    <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Format: jpg, png, jpeg. Maks 2MB.</div>
                                </div>
                            </div>

                            <hr class="my-4">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.produk') }}" class="btn btn-light px-4 border">Kembali</a>
                                <button type="submit" class="btn btn-dark px-4 fw-bold shadow-sm">
                                    <i class="bi bi-plus-circle me-2"></i>SIMPAN PRODUK
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>