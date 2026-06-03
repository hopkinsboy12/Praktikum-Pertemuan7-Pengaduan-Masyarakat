@extends('layouts.app')
@section('page-title', 'Detail Masyarakat')

@section('content')

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--primary);">
                Detail Masyarakat
            </h5>
            <small class="text-muted">Informasi lengkap data masyarakat</small>
        </div>
    </div>

    <div class="row g-4">

        {{-- Card Info --}}
        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person-circle me-2 text-danger"></i>
                    Informasi Pribadi
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted" width="120">NIK</td>
                            <td><code>{{ $masyarakat->nik }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama</td>
                            <td class="fw-semibold">{{ $masyarakat->nama }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat</td>
                            <td>{{ $masyarakat->alamat }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telepon</td>
                            <td>{{ $masyarakat->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Terdaftar</td>
                            <td>{{ $masyarakat->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('masyarakat.edit', $masyarakat->id) }}" class="btn btn-warning btn-sm"
                        style="border-radius:8px;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('masyarakat.destroy', $masyarakat->id) }}" method="POST"
                        onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" style="border-radius:8px;">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Card Daftar Pengaduan --}}
        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        <i class="bi bi-chat-left-text me-2 text-danger"></i>
                        Riwayat Pengaduan
                    </span>
                    <span class="badge rounded-pill px-3" style="background:#FEE2E2;color:#DC2626;">
                        {{ $masyarakat->pengaduans->count() }} pengaduan
                    </span>
                </div>
                <div class="card-body p-0">
                    @forelse($masyarakat->pengaduans as $p)
                        <div class="p-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold mb-1">{{ $p->judul }}</div>
                                    <div class="text-muted small mb-2">
                                        {{ Str::limit($p->pengaduan, 80) }}
                                    </div>
                                    <span class="badge rounded-pill px-2"
                                        style="background:#F3F4F6;color:#374151;font-size:0.7rem;">
                                        {{ $p->kategori }}
                                    </span>
                                </div>
                                <div class="text-end ms-3">
                                    @if ($p->status == 'Menunggu')
                                        <span class="badge-menunggu">Menunggu</span>
                                    @elseif($p->status == 'Diproses')
                                        <span class="badge-diproses">Diproses</span>
                                    @else
                                        <span class="badge-selesai">Selesai</span>
                                    @endif
                                    <div class="text-muted mt-1" style="font-size:0.72rem;">
                                        {{ $p->tanggal->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-inbox display-6 d-block mb-2"></i>
                            Belum ada pengaduan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

@endsection
