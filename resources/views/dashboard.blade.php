@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas pesanan, pelanggan langganan, dan stok Galon / Gas LPG')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Pelanggan Langganan</div>
                    <h3 class="fw-bold mb-0">{{ $totalPelanggan }}</h3>
                    <small class="text-success">{{ $pelangganAktif }} aktif</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Jenis Produk</div>
                    <h3 class="fw-bold mb-0">{{ $totalProduk }}</h3>
                    <small class="{{ $stokMenipis > 0 ? 'text-danger' : 'text-muted' }}">{{ $stokMenipis }} stok menipis</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Pesanan Proses</div>
                    <h3 class="fw-bold mb-0">{{ $pesananMenunggu }}</h3>
                    <small class="text-warning">Menunggu / diantar</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Omzet Hari Ini</div>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h4>
                    <small class="text-muted">Transaksi tercatat</small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
                <a href="{{ route('pesanans.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Catat Pesanan
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $p)
                            <tr>
                                <td class="fw-semibold">{{ $p->kode_pesanan }}</td>
                                <td>{{ $p->pelanggan->nama }}</td>
                                <td>{{ $p->produk->nama_produk }}</td>
                                <td>{{ $p->jumlah }}</td>
                                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $badge = match($p->status_antar) {
                                            'selesai' => 'success',
                                            'diantar' => 'info',
                                            default => 'warning',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ ucfirst($p->status_antar) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Peringatan Stok Menipis (&le; 10)</h6>
            @forelse ($produkStokRendah as $prod)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <div class="fw-semibold">{{ $prod->nama_produk }}</div>
                        <small class="text-muted">{{ $prod->kategori }}</small>
                    </div>
                    <span class="badge bg-danger">Sisa {{ $prod->stok }}</span>
                </div>
            @empty
                <p class="text-muted small mb-0">Semua stok produk dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
