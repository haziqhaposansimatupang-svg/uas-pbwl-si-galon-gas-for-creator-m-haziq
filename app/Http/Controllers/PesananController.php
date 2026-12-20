<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $pesanans = Pesanan::with(['pelanggan', 'produk', 'user'])
            ->when($search, function ($query, $search) {
                $query->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    })
                    ->orWhereHas('produk', function ($q) use ($search) {
                        $q->where('nama_produk', 'like', "%{$search}%");
                    });
            })
            ->when($status, function ($query, $status) {
                $query->where('status_antar', $status);
            })
            ->latest('tanggal_pesan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pesanans.index', compact('pesanans', 'search', 'status'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $produks = Produk::orderBy('kategori')->orderBy('nama_produk')->get();
        $kodeOtomatis = 'PSN-' . now()->format('Ymd') . '-' . str_pad((string) (Pesanan::whereDate('created_at', now())->count() + 1), 3, '0', STR_PAD_LEFT);

        return view('pesanans.create', compact('pelanggans', 'produks', 'kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pesanan' => 'required|string|max:25|unique:pesanans,kode_pesanan',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'produk_id' => 'required|exists:produks,id',
            'tanggal_pesan' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'status_antar' => 'required|in:menunggu,diantar,selesai',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $produk = Produk::lockForUpdate()->findOrFail($validated['produk_id']);

            if ($produk->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok}).",
                ]);
            }

            $produk->decrement('stok', $validated['jumlah']);

            Pesanan::create([
                'kode_pesanan' => $validated['kode_pesanan'],
                'pelanggan_id' => $validated['pelanggan_id'],
                'produk_id' => $validated['produk_id'],
                'user_id' => Auth::id(),
                'tanggal_pesan' => $validated['tanggal_pesan'],
                'jumlah' => $validated['jumlah'],
                'total_harga' => $produk->harga * $validated['jumlah'],
                'status_antar' => $validated['status_antar'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()->route('pesanans.index')
            ->with('success', 'Pesanan berhasil disimpan dan stok produk diperbarui.');
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $produks = Produk::orderBy('kategori')->orderBy('nama_produk')->get();

        return view('pesanans.edit', compact('pesanan', 'pelanggans', 'produks'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'kode_pesanan' => 'required|string|max:25|unique:pesanans,kode_pesanan,' . $pesanan->id,
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'produk_id' => 'required|exists:produks,id',
            'tanggal_pesan' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'status_antar' => 'required|in:menunggu,diantar,selesai',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $pesanan) {
            $produkLama = Produk::lockForUpdate()->findOrFail($pesanan->produk_id);
            $produkLama->increment('stok', $pesanan->jumlah);

            $produkBaru = Produk::lockForUpdate()->findOrFail($validated['produk_id']);
            if ($produkBaru->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$produkBaru->nama_produk} tidak mencukupi (tersisa {$produkBaru->stok}).",
                ]);
            }

            $produkBaru->decrement('stok', $validated['jumlah']);

            $pesanan->update([
                'kode_pesanan' => $validated['kode_pesanan'],
                'pelanggan_id' => $validated['pelanggan_id'],
                'produk_id' => $validated['produk_id'],
                'tanggal_pesan' => $validated['tanggal_pesan'],
                'jumlah' => $validated['jumlah'],
                'total_harga' => $produkBaru->harga * $validated['jumlah'],
                'status_antar' => $validated['status_antar'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()->route('pesanans.index')
            ->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        DB::transaction(function () use ($pesanan) {
            $produk = Produk::lockForUpdate()->find($pesanan->produk_id);
            if ($produk) {
                $produk->increment('stok', $pesanan->jumlah);
            }
            $pesanan->delete();
        });

        return redirect()->route('pesanans.index')
            ->with('success', 'Pesanan berhasil dihapus dan stok produk telah dikembalikan.');
    }
}
