@extends('layouts.app')

@section('title', 'Produk & Stok')
@section('subtitle', 'Kelola daftar harga dan ketersediaan Galon serta Gas LPG')

@section('content')
<div class="card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form action="{{ route('produks.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari produk...">
            <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Kategori</option>
                <option value="Galon" {{ $kategori === 'Galon' ? 'selected' : '' }}>Galon</option>
                <option value="Gas LPG" {{ $kategori === 'Gas LPG' ? 'selected' : '' }}>Gas LPG</option>
            </select>
            <button type="submit" class="btn btn-outline-primary btn-sm">Filter</button>
            @if ($search || $kategori)
                <a href="{{ route('produks.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('produks.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->kode_produk }}</td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>
                            <span class="badge bg-{{ $item->kategori === 'Galon' ? 'info' : 'primary' }}">{{ $item->kategori }}</span>
                        </td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $item->stok <= 10 ? 'danger' : 'success' }}">{{ $item->stok }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('produks.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('produks.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">Data produk belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $produks->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
