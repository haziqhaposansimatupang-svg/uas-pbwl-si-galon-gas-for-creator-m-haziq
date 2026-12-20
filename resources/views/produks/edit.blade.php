@extends('layouts.app')

@section('title', 'Edit Produk')
@section('subtitle', 'Perbarui harga atau jumlah stok produk')

@section('content')
<div class="card p-4" style="max-width: 720px;">
    <form action="{{ route('produks.update', $produk) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kode Produk</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}" class="form-control @error('kode_produk') is-invalid @enderror" required>
                @error('kode_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
                @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                    <option value="Galon" {{ old('kategori', $produk->kategori) === 'Galon' ? 'selected' : '' }}>Galon</option>
                    <option value="Gas LPG" {{ old('kategori', $produk->kategori) === 'Gas LPG' ? 'selected' : '' }}>Gas LPG</option>
                </select>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" class="form-control @error('harga') is-invalid @enderror" required>
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" class="form-control @error('stok') is-invalid @enderror" required>
                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
            <a href="{{ route('produks.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
