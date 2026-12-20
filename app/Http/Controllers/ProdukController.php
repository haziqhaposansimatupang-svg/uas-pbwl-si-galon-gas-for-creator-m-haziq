<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');

        $produks = Produk::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kode_produk', 'like', "%{$search}%");
            })
            ->when($kategori, function ($query, $kategori) {
                $query->where('kategori', $kategori);
            })
            ->orderBy('kategori')
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        return view('produks.index', compact('produks', 'search', 'kategori'));
    }

    public function create()
    {
        $nextNumber = Produk::count() + 1;
        $kodeOtomatis = 'PRD-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        return view('produks.create', compact('kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_produk' => 'required|string|max:20|unique:produks,kode_produk',
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|in:Galon,Gas LPG',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Produk::create($validated);

        return redirect()->route('produks.index')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('produks.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'kode_produk' => 'required|string|max:20|unique:produks,kode_produk,' . $produk->id,
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|in:Galon,Gas LPG',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $produk->update($validated);

        return redirect()->route('produks.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        try {
            $produk->delete();
            return redirect()->route('produks.index')
                ->with('success', 'Data produk berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('produks.index')
                ->with('error', 'Produk tidak dapat dihapus karena masih digunakan pada data pesanan.');
        }
    }
}
