<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $pelanggans = Pelanggan::query()
            ->when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelanggans.index', compact('pelanggans', 'search'));
    }

    public function create()
    {
        $nextNumber = Pelanggan::count() + 1;
        $kodeOtomatis = 'PLG-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        return view('pelanggans.create', compact('kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pelanggan' => 'required|string|max:20|unique:pelanggans,kode_pelanggan',
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'status_langganan' => 'required|in:aktif,nonaktif',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('pelanggans.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggans.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'kode_pelanggan' => 'required|string|max:20|unique:pelanggans,kode_pelanggan,' . $pelanggan->id,
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'status_langganan' => 'required|in:aktif,nonaktif',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggans.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
            return redirect()->route('pelanggans.index')
                ->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('pelanggans.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki riwayat pesanan.');
        }
    }
}
