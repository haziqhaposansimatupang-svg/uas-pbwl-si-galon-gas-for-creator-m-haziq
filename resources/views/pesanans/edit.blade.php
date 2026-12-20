@extends('layouts.app')

@section('title', 'Edit Pesanan')
@section('subtitle', 'Perbarui detail pesanan atau ubah status pengantaran')

@section('content')
<div class="card p-4" style="max-width: 780px;">
    <form action="{{ route('pesanans.update', $pesanan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kode Pesanan</label>
                <input type="text" name="kode_pesanan" value="{{ old('kode_pesanan', $pesanan->kode_pesanan) }}" class="form-control @error('kode_pesanan') is-invalid @enderror" required>
                @error('kode_pesanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Pesan</label>
                <input type="date" name="tanggal_pesan" value="{{ old('tanggal_pesan', $pesanan->tanggal_pesan->toDateString()) }}" class="form-control @error('tanggal_pesan') is-invalid @enderror" required>
                @error('tanggal_pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Pelanggan</label>
                <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                    @foreach ($pelanggans as $p)
                        <option value="{{ $p->id }}" {{ old('pelanggan_id', $pesanan->pelanggan_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->kode_pelanggan }})
                        </option>
                    @endforeach
                </select>
                @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Produk</label>
                <select name="produk_id" id="produk_id" class="form-select @error('produk_id') is-invalid @enderror" required>
                    @foreach ($produks as $prod)
                        <option value="{{ $prod->id }}" data-harga="{{ $prod->harga }}" {{ old('produk_id', $pesanan->produk_id) == $prod->id ? 'selected' : '' }}>
                            {{ $prod->nama_produk }} — Rp {{ number_format($prod->harga, 0, ',', '.') }} (Stok: {{ $prod->stok }})
                        </option>
                    @endforeach
                </select>
                @error('produk_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" class="form-control @error('jumlah') is-invalid @enderror" required>
                @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Estimasi Total</label>
                <input type="text" id="preview_total" class="form-control bg-light fw-bold" value="Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}" readonly>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status Antar</label>
                <select name="status_antar" class="form-select @error('status_antar') is-invalid @enderror" required>
                    <option value="menunggu" {{ old('status_antar', $pesanan->status_antar) === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diantar" {{ old('status_antar', $pesanan->status_antar) === 'diantar' ? 'selected' : '' }}>Diantar</option>
                    <option value="selesai" {{ old('status_antar', $pesanan->status_antar) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status_antar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Catatan (Opsional)</label>
                <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $pesanan->catatan) }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update Pesanan</button>
            <a href="{{ route('pesanans.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function hitungTotal() {
        const select = document.getElementById('produk_id');
        const harga = Number(select.options[select.selectedIndex]?.dataset?.harga || 0);
        const qty = Number(document.getElementById('jumlah').value || 0);
        document.getElementById('preview_total').value = 'Rp ' + (harga * qty).toLocaleString('id-ID');
    }
    document.getElementById('produk_id').addEventListener('change', hitungTotal);
    document.getElementById('jumlah').addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endpush
