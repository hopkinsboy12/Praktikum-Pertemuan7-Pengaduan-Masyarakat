@extends('layouts.app')
@section('page-title', 'Detail Pengaduan')

@section('content')

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--primary);">Detail Pengaduan</h5>
            <small class="text-muted">Informasi lengkap pengaduan</small>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        <i class="bi bi-chat-left-text me-2 text-danger"></i>
                        {{ $pengaduan->judul }}
                    </span>
                    @if ($pengaduan->status == 'Menunggu')
                        <span class="badge-menunggu">Menunggu</span>
                    @elseif($pengaduan->status == 'Diproses')
                        <span class="badge-diproses">Diproses</span>
                    @else
                        <span class="badge-selesai">Selesai</span>
                    @endif
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">{{ $pengaduan->pengaduan }}</p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;">
                                <small class="text-muted d-block mb-1">Kategori</small>
                                <span class="fw-semibold">{{ $pengaduan->kategori }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;">
                                <small class="text-muted d-block mb-1">Lokasi</small>
                                <span class="fw-semibold">{{ $pengaduan->lokasi }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;">
                                <small class="text-muted d-block mb-1">Tanggal</small>
                                <span class="fw-semibold">
                                    {{ $pengaduan->tanggal->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#F8FAFC;">
                                <small class="text-muted d-block mb-1">Dilaporkan</small>
                                <span class="fw-semibold">
                                    {{ $pengaduan->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('pengaduan.edit', $pengaduan->id) }}" class="btn btn-warning btn-sm"
                        style="border-radius:8px;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}" method="POST"
                        onsubmit="return confirm('Hapus pengaduan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" style="border-radius:8px;">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Info Pelapor --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-person me-2 text-danger"></i>Data Pelapor
                </div>
                <div class="card-body">
                    {{-- Akses relasi belongsTo langsung di view --}}
                    <div class="text-center mb-3">
                        <div
                            style="width:56px;height:56px;background:#FEE2E2;
                                    border-radius:50%;display:flex;align-items:center;
                                    justify-content:center;margin:0 auto;">
                            <i class="bi bi-person-fill" style="font-size:1.5rem;color:#DC2626;"></i>
                        </div>
                    </div>
                    <table class="table table-borderless mb-0 small">
                        <tr>
                            <td class="text-muted">Nama</td>
                            <td class="fw-semibold">
                                {{ $pengaduan->masyarakat->nama }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">NIK</td>
                            <td><code>{{ $pengaduan->masyarakat->nik }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telepon</td>
                            <td>{{ $pengaduan->masyarakat->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat</td>
                            <td>{{ $pengaduan->masyarakat->alamat }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
