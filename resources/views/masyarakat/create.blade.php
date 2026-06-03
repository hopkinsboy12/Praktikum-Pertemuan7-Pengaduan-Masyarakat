@extends('layouts.app')
@section('page-title', 'Tambah Masyarakat')

@section('content')

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--primary);">
                Tambah Data Masyarakat
            </h5>
            <small class="text-muted">Isi form berikut dengan lengkap</small>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-person-plus me-2 text-danger"></i>
                    Form Tambah Masyarakat
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('masyarakat.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nik" value="{{ old('nik') }}"
                                class="form-control @error('nik') is-invalid @enderror" placeholder="16 digit NIK"
                                maxlength="16">
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" value="{{ old('nama') }}"
                                class="form-control @error('nama') is-invalid @enderror" placeholder="Nama lengkap">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                                placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon') }}"
                                class="form-control @error('telepon') is-invalid @enderror"
                                placeholder="Contoh: 081234567890">
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4" style="border-radius:8px;">
                                <i class="bi bi-save me-1"></i>Simpan
                            </button>
                            <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary px-4"
                                style="border-radius:8px;">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
