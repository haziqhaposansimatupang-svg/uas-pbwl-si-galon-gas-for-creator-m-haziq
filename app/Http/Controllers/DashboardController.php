<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $pelangganAktif = Pelanggan::where('status_langganan', 'aktif')->count();
        $totalProduk = Produk::count();
        $stokMenipis = Produk::where('stok', '<=', 10)->count();
        $pesananMenunggu = Pesanan::whereIn('status_antar', ['menunggu', 'diantar'])->count();
        $pendapatanHariIni = Pesanan::whereDate('tanggal_pesan', now()->toDateString())->sum('total_harga');

        $pesananTerbaru = Pesanan::with(['pelanggan', 'produk', 'user'])
            ->latest('tanggal_pesan')
            ->latest('id')
            ->take(5)
            ->get();

        $produkStokRendah = Produk::where('stok', '<=', 10)
            ->orderBy('stok')
            ->get();

        return view('dashboard', compact(
            'totalPelanggan',
            'pelangganAktif',
            'totalProduk',
            'stokMenipis',
            'pesananMenunggu',
            'pendapatanHariIni',
            'pesananTerbaru',
            'produkStokRendah'
        ));
    }
}
