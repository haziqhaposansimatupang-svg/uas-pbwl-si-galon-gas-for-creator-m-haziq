@extends('layouts.app')

@section('title', 'Data Pesanan')
@section('subtitle', 'Riwayat transaksi pesanan dan status pengantaran Galon / Gas LPG')

@section('content')
<div class="card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form action="{{ route('pesanans.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode, pelanggan, produk...">
            <select name="status" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diantar" {{ $status === 'diantar' ? 'selected' : '' }}>Diantar</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="btn btn-outline-primary btn-sm">Filter</button>
            @if ($search || $status)
                <a href="{{ route('pesanans.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('pesanans.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pesanan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Petugas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->kode_pesanan }}</td>
                        <td>{{ $item->tanggal_pesan->format('d/m/Y') }}</td>
                        <td>{{ $item->pelanggan->nama }}</td>
                        <td>{{ $item->produk->nama_produk }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $badge = match($item->status_antar) {
                                    'selesai' => 'success',
                                    'diantar' => 'info',
                                    default => 'warning',
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ ucfirst($item->status_antar) }}</span>
                        </td>
                        <td class="small text-muted">{{ $item->user->name }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pesanans.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pesanans.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesanan ini? Stok produk akan dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $pesanans->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
