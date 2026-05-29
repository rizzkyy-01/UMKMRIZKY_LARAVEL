<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Halaman Dashboard Utama (Sudah Diperbaiki Anti-Error & Akurat)
    public function index()
    {
        // 1. Hitung total data berdasarkan baris database asli
        $total_produk = Produk::count();
        $total_pelanggan = User::where('role', 'pelanggan')->count();
        $total_transaksi = Transaksi::count(); 

        // 2. Total Pesanan Sukses HANYA menghitung yang statusnya 'selesai'
        $total_pesanan_sukses = Transaksi::where('status_pesanan', 'selesai')->count();

        // 3. Hitung omset masuk HANYA dari transaksi aktif/selesai (batal & pending tidak ikut dihitung)
        $omset_masuk = Transaksi::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->sum('total_harga');

        // 4. Ambil 3 Transaksi Terbaru untuk tabel dashboard (relasi dengan model User)
        $transaksi_terbaru = Transaksi::with('user')->latest()->take(3)->get();

        // 5. Ambil produk yang stoknya menipis (stok kurang dari atau sama dengan 5)
        $stok_menipis = Produk::where('stok', '<=', 5)->latest()->take(5)->get();

        // Oper semua variabel ke view admin.dashboard
        return view('admin.dashboard', compact(
            'total_produk', 
            'total_pelanggan', 
            'total_transaksi', 
            'total_pesanan_sukses', 
            'omset_masuk', 
            'transaksi_terbaru', 
            'stok_menipis'
        ));
    }

    // --- MANAJEMEN PRODUK ---
    public function produk()
    {
        $semua_produk = Produk::all();
        return view('admin.produk', compact('semua_produk'));
    }

    public function tambah_produk()
    {
        return view('admin.tambah_produk');
    }

    public function simpan_produk(Request $request)
    {
        $request->validate([
            'nama'      => 'required',
            'harga'     => 'required|numeric',
            'stok'      => 'required|numeric',
            'kategori'  => 'required',
            'ukuran'    => 'required', 
            'deskripsi' => 'nullable',
            'poto'      => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $file = $request->file('poto');
        $nama_poto = time() . "_" . $file->getClientOriginalName();
        $file->move(public_path('images'), $nama_poto);

        Produk::create([
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'kategori'  => $request->kategori,
            'ukuran'    => $request->ukuran, 
            'deskripsi' => $request->deskripsi,
            'poto'      => $nama_poto, 
        ]);

        return redirect()->route('admin.produk')->with('success', 'Produk Wingman berhasil ditambahkan!');
    }

    public function edit_produk($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.edit_produk', compact('produk'));
    }

    public function update_produk(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required',
            'harga'    => 'required|numeric',
            'stok'     => 'required|numeric',
            'kategori' => 'required',
            'ukuran'   => 'required', 
            'poto'     => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $data = $request->only(['nama', 'harga', 'stok', 'kategori', 'ukuran', 'deskripsi']);

        if ($request->hasFile('poto')) {
            if ($produk->poto && File::exists(public_path('images/' . $produk->poto))) {
                File::delete(public_path('images/' . $produk->poto));
            }
            $file = $request->file('poto');
            $nama_poto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama_poto);
            $data['poto'] = $nama_poto;
        }

        $produk->update($data);
        return redirect()->route('admin.produk')->with('success', 'Data produk dan ukuran berhasil diperbarui!');
    }

    public function hapus_produk($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->poto && File::exists(public_path('images/' . $produk->poto))) {
            File::delete(public_path('images/' . $produk->poto));
        }
        $produk->delete();
        return redirect()->route('admin.produk')->with('success', 'Produk dihapus!');
    }

    // --- MANAJEMEN TRANSAKSI ---
    public function transaksi()
    {
        $semua_transaksi = Transaksi::with('user')->orderBy('tanggal', 'desc')->get();
        return view('admin.transaksi', compact('semua_transaksi'));
    }

    // INI FUNGSI BARU BUAT UPDATE STATUS PESANAN
    public function update_status_transaksi(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status_pesanan' => $request->status_pesanan
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate!');
    }

    // --- MANAJEMEN PELANGGAN ---
    public function pelanggan()
    {
        $semua_pelanggan = User::where('role', 'pelanggan')->get();
        return view('admin.pelanggan', compact('semua_pelanggan'));
    }

    public function reset_password($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make('password123')
        ]);

        return redirect()->route('admin.pelanggan')->with('success', 'Password ' . $user->nama . ' berhasil direset jadi: password123');
    }
}