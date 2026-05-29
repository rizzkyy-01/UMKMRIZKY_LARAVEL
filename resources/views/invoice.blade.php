<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #TRX-{{ $transaksi->id_transaksi }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .btn-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">WINGMAN DENIM</h2>
                        <p class="text-muted">Authentic & Quality Goods</p>
                    </div>
                    <div class="text-end">
                        <h4 class="fw-bold">INVOICE</h4>
                        <span>#TRX-{{ $transaksi->id_transaksi }}</span>
                    </div>
                </div>

                <hr>

                <div class="row mb-4">
                    <div class="col-6">
                        <p class="small text-muted mb-1">Diterbitkan Untuk:</p>
                        <h6 class="fw-bold">{{ $transaksi->user->nama }}</h6>
                        <p class="small mb-0">{{ $transaksi->user->hp }}</p>
                        <p class="small text-muted">{{ $transaksi->user->alamat }}</p>
                    </div>
                    <div class="col-6 text-end">
                        <p class="small text-muted mb-1">Tanggal Transaksi:</p>
                        <h6 class="fw-bold">{{ date('d F Y', strtotime($transaksi->tanggal)) }}</h6>
                    </div>
                </div>

                <table class="table table-borderless">
                    <thead class="table-dark">
                        <tr>
                            <th>Item Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detail as $item)
                        <tr>
                            <td>{{ $item->produk->nama }}</td>
                            <td class="text-center">{{ $item->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($item->jumlah * $item->produk->harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold pt-4">TOTAL PEMBAYARAN</td>
                            <td class="text-end fw-bold pt-4 text-primary fs-5">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="mt-5 text-center">
                    <p class="small text-muted">Terima kasih telah berbelanja di Wingman Denim!</p>
                    <button onclick="window.print()" class="btn btn-dark btn-print mt-3">
                        <i class="bi bi-printer"></i> Cetak Invoice
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-print mt-3">Kembali ke Toko</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>