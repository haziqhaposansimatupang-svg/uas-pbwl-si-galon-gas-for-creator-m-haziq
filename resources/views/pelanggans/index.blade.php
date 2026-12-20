@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('subtitle', 'Kelola daftar pelanggan langganan Galon dan Gas LPG')

@section('content')
<div class="card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form action="{{ route('pelanggans.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama, kode, atau HP...">
            <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
            @if ($search)
                <a href="{{ route('pelanggans.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('pelanggans.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pelanggan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->kode_pelanggan }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status_langganan === 'aktif' ? 'success' : 'secondary' }}">
                                {{ ucfirst($item->status_langganan) }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pelanggans.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pelanggans.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">Data pelanggan belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $pelanggans->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
