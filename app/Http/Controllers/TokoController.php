<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Detail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon; // <-- Buat ngitung selisih jam pembatalan

class TokoController extends Controller
{
    // Tampilan Katalog dengan Fitur Filter Kategori & Pencarian (Search)
    public function index(Request $request)
    {
        // Mulai query builder
        $query = Produk::query();

        // 1. Logic Filter Kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        // 2. Logic Fitur Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            // Pake closure (function) biar orWhere nggak ngerusak filter kategori
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori', 'like', '%' . $request->search . '%');
            });
        }

        // Ambil hasil akhirnya
        $produk = $query->get();

        return view('welcome', compact('produk'));
    }

    // Detail Produk (Spek Denim)
    public function detail($id)
    {
        $p = Produk::findOrFail($id);
        return view('detail', compact('p'));
    }

    // Menambahkan Produk ke Keranjang
    public function tambahKeKeranjang(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk belanja!');
        }

        $p = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                "nama" => $p->nama,
                "jumlah" => 1,
                "harga" => $p->harga,
                "poto" => $p->poto
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('keranjang')->with('success', 'Produk masuk keranjang!');
    }

    public function keranjang()
    {
        return view('keranjang');
    }

    public function hapusItem($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Item dihapus!');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart) return back()->with('error', 'Keranjang kosong!');

        $total = 0;
        foreach($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $transaksi = Transaksi::create([
            'id_pelanggan' => Auth::id(),
            'tanggal' => now(),
            'total_harga' => $total
        ]);

        foreach($cart as $id => $item) {
            Detail::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_produk' => $id,
                'jumlah' => $item['jumlah']
            ]);

            $p = Produk::find($id);
            $p->stok -= $item['jumlah'];
            $p->save();
        }

        session()->forget('cart');
        return redirect()->route('profile')->with('success', 'Pembelian berhasil!');
    }

    public function profile()
    {
        $user = Auth::user();
        $riwayat = Transaksi::where('id_pelanggan', $user->id)->get();
        return view('profile', compact('user', 'riwayat'));
    }

    // Update Data Profil Pelanggan
    public function update_profile(Request $request)
    {
        $user = User::find(Auth::id());
        $user->nama = $request->nama;
        $user->hp = $request->hp;
        
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        return back()->with('success', 'Profil diperbarui!');
    }

    // Cetak Invoice Nota Belanja (SUDAH DIPROTEKSI ANTI-AKSES PESANAN BATAL)
    public function cetakInvoice($id)
    {
        $transaksi = Transaksi::with(['user', 'detail.produk'])->findOrFail($id);
        
        // Keamanan hak akses
        if (Auth::user()->role == 'pelanggan' && $transaksi->id_pelanggan != Auth::id()) {
            abort(403);
        }

        // JIKA STATUS TRANSAKSI NYA BATAL, TENDANG BALIK KE PROFILE DENGAN PESAN ERROR
        if (strtolower($transaksi->status_pesanan) == 'batal') {
            return redirect()->route('profile')->with('error', 'Invoice tidak dapat diakses karena pesanan ini telah dibatalkan!');
        }

        return view('invoice', compact('transaksi'));
    }

    // --- FITUR BATAL PESANAN PELANGGAN (MAKSIMAL 24 JAM) ---
    public function batalPesanan($id)
    {
        // 1. Cari transaksi berdasarkan id_transaksi pelanggannya
        $transaksi = Transaksi::where('id_transaksi', $id)->firstOrFail();

        // 2. Keamanan: Cek biar orang lain gak bisa asal ngebatalin orderan via URL
        if ($transaksi->id_pelanggan != Auth::id()) {
            abort(403, 'Akses ditolak, bray!');
        }

        // 3. Validasi Status: Menggunakan strtolower biar matching sama text 'pending' di DB lu
        if (strtolower($transaksi->status_pesanan) !== 'pending') {
            return redirect()->back()->with('error', 'Pesanan tidak bisa dibatalkan karena sedang diproses atau sudah selesai!');
        }

        // 4. Validasi Waktu: Maksimal pembatalan adalah 24 jam semenjak checkout
        $waktu_transaksi = Carbon::parse($transaksi->tanggal);
        if (now()->diffInHours($waktu_transaksi) >= 24) {
            return redirect()->back()->with('error', 'Batas waktu pembatalan (1 hari) sudah habis, bray.');
        }

        // 5. Kembalikan Stok Produk yang Udah Dikurangin ke Semula
        $details = Detail::where('id_transaksi', $transaksi->id_transaksi)->get();
        foreach ($details as $item) {
            $p = Produk::find($item->id_produk);
            if ($p) {
                $p->stok += $item->jumlah;
                $p->save();
            }
        }

        // 6. Ubah status transaksi jadi 'batal' (huruf kecil semua sesuai isi table tb_transaksi)
        $transaksi->status_pesanan = 'batal';
        $transaksi->save();

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan. Stok barang otomatis kembali!');
    }
}