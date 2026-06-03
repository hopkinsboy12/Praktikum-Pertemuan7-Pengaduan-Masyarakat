@extends('layouts.app')
@section('page-title', 'Tambah Pengaduan')

@section('content')

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--primary);">Tambah Pengaduan</h5>
            <small class="text-muted">Isi form berikut dengan lengkap</small>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-chat-left-plus me-2 text-danger"></i>
                    Form Tambah Pengaduan
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pengaduan.store') }}" method="POST">
                        @csrf

                        {{-- Pelapor --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pelapor
                                <span class="text-danger">*</span>
                            </label>
                            <select name="masyarakat_id" class="form-select @error('masyarakat_id') is-invalid @enderror">
                                <option value="">-- Pilih Pelapor --</option>
                                @foreach ($masyarakats as $m)
                                    <option value="{{ $m->id }}"
                                        {{ old('masyarakat_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama }} — {{ $m->nik }}
                                    </option>
                                @endforeach
                            </select>
                            @error('masyarakat_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Judul --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Pengaduan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="judul" value="{{ old('judul') }}"
                                class="form-control @error('judul') is-invalid @enderror"
                                placeholder="Judul singkat pengaduan">
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Isi Pengaduan --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Isi Pengaduan
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="pengaduan" rows="4" class="form-control @error('pengaduan') is-invalid @enderror"
                                placeholder="Jelaskan pengaduan secara detail...">{{ old('pengaduan') }}</textarea>
                            @error('pengaduan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            {{-- Kategori --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach (['Infrastruktur', 'Pelayanan Publik', 'Keamanan', 'Lingkungan', 'Lainnya'] as $kat)
                                        <option value="{{ $kat }}"
                                            {{ old('kategori') == $kat ? 'selected' : '' }}>
                                            {{ $kat }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach (['Menunggu', 'Diproses', 'Selesai'] as $st)
                                        <option value="{{ $st }}"
                                            {{ old('status', 'Menunggu') == $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Lokasi
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                                    class="form-control @error('lokasi') is-invalid @enderror"
                                    placeholder="Lokasi kejadian">
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Tanggal --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                                    class="form-control @error('tanggal') is-invalid @enderror">
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary px-4" style="border-radius:8px;">
                                <i class="bi bi-save me-1"></i>Simpan
                            </button>
                            <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary px-4"
                                style="border-radius:8px;">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
