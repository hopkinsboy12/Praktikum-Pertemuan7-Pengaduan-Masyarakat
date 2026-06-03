@extends('layouts.app')
@section('page-title', 'Pengaduan')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        <div class="me-auto">
            <h5 class="fw-bold mb-0" style="color:var(--primary);">
                <i class="bi bi-chat-left-text me-2"></i>Daftar Pengaduan
            </h5>
            <small class="text-muted">Kelola semua pengaduan masyarakat</small>
        </div>

        {{-- Search + Filter Status --}}
        <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">

            <div class="input-group shadow-sm" style="width:280px;">
                <span class="input-group-text bg-white border-end-0" style="border-radius:10px 0 0 10px;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                    class="form-control border-start-0 border-end-0" placeholder="Cari judul, pelapor...">
                <button type="submit" class="btn btn-primary border-0" style="border-radius:0 10px 10px 0;">Cari</button>
            </div>

            {{-- Filter status --}}
            <select name="status" class="form-select shadow-sm" style="width:140px;border-radius:10px;"
                onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ $status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Diproses" {{ $status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            @if ($search || $status)
                <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary" style="border-radius:10px;"
                    title="Reset">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>

        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary shadow-sm" style="border-radius:10px;">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4"
            style="border-radius:10px; border-left:4px solid #16A34A;">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:45px;">#</th>
                        <th>Pelapor</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $i => $item)
                        <tr>
                            <td class="text-muted">
                                {{ $pengaduans->firstItem() + $i }}
                            </td>
                            <td>
                                {{-- Ini inti dari relasi belongsTo --}}
                                {{-- Akses nama pelapor langsung dari relasi --}}
                                <div class="fw-semibold">
                                    {{ $item->masyarakat->nama }}
                                </div>
                                <small class="text-muted">
                                    {{ $item->masyarakat->nik }}
                                </small>
                            </td>
                            <td>{{ Str::limit($item->judul, 35) }}</td>
                            <td>
                                <span class="badge rounded-pill px-2"
                                    style="background:#F3F4F6;color:#374151;font-size:0.75rem;">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="text-muted">
                                {{ Str::limit($item->lokasi, 30) }}
                            </td>
                            <td>
                                @if ($item->status == 'Menunggu')
                                    <span class="badge-menunggu">Menunggu</span>
                                @elseif($item->status == 'Diproses')
                                    <span class="badge-diproses">Diproses</span>
                                @else
                                    <span class="badge-selesai">Selesai</span>
                                @endif
                            </td>
                            <td class="text-muted">
                                {{ $item->tanggal->format('d M Y') }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('pengaduan.show', $item->id) }}" class="btn btn-sm text-white"
                                        style="background:#0EA5E9;border-radius:8px;">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('pengaduan.edit', $item->id) }}" class="btn btn-warning btn-sm"
                                        style="border-radius:8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('pengaduan.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus pengaduan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="border-radius:8px;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                Belum ada data pengaduan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengaduans->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center"
                style="border-top:1px solid var(--border);">
                <small class="text-muted">
                    Menampilkan {{ $pengaduans->firstItem() }}–{{ $pengaduans->lastItem() }}
                    dari {{ $pengaduans->total() }} data
                </small>
                {{ $pengaduans->links() }}
            </div>
        @endif
    </div>

@endsection
