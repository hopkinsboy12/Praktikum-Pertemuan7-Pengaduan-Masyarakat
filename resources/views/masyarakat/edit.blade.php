@extends('layouts.app')
@section('page-title', 'Edit Masyarakat')

@section('content')

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--primary);">Edit Data Masyarakat</h5>
            <small class="text-muted">Perbarui informasi masyarakat</small>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2 text-danger"></i>
                    Form Edit — {{ $masyarakat->nama }}
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('masyarakat.update', $masyarakat->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nik" value="{{ old('nik', $masyarakat->nik) }}"
                                class="form-control @error('nik') is-invalid @enderror" maxlength="16">
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" value="{{ old('nama', $masyarakat->nama) }}"
                                class="form-control @error('nama') is-invalid @enderror">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $masyarakat->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $masyarakat->telepon) }}"
                                class="form-control @error('telepon') is-invalid @enderror">
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning px-4" style="border-radius:8px;">
                                <i class="bi bi-save me-1"></i>Perbarui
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
