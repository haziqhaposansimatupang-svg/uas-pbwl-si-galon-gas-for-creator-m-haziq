@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('subtitle', 'Perbarui informasi pelanggan langganan')

@section('content')
<div class="card p-4" style="max-width: 720px;">
    <form action="{{ route('pelanggans.update', $pelanggan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kode Pelanggan</label>
                <input type="text" name="kode_pelanggan" value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}" class="form-control @error('kode_pelanggan') is-invalid @enderror" required>
                @error('kode_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" required>
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status Langganan</label>
                <select name="status_langganan" class="form-select @error('status_langganan') is-invalid @enderror" required>
                    <option value="aktif" {{ old('status_langganan', $pelanggan->status_langganan) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status_langganan', $pelanggan->status_langganan) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status_langganan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
            <a href="{{ route('pelanggans.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
