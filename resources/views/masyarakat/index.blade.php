@extends('layouts.app')
@section('page-title', 'Data Masyarakat')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        <div class="me-auto">
            <h5 class="fw-bold mb-0" style="color:var(--primary);">
                <i class="bi bi-people me-2"></i>Data Masyarakat
            </h5>
            <small class="text-muted">Kelola data masyarakat terdaftar</small>
        </div>

        {{-- Search --}}
        <form action="{{ route('masyarakat.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group shadow-sm" style="width:300px;">
                <span class="input-group-text bg-white border-end-0" style="border-radius:10px 0 0 10px;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                    class="form-control border-start-0 border-end-0" placeholder="Cari NIK, nama, alamat...">
                <button type="submit" class="btn btn-primary border-0" style="border-radius:0 10px 10px 0;">Cari</button>
            </div>
            @if ($search)
                <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary" style="border-radius:10px;"
                    title="Reset">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>

        <a href="{{ route('masyarakat.create') }}" class="btn btn-primary shadow-sm" style="border-radius:10px;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Data
        </a>
    </div>

    {{-- Alert sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4"
            style="border-radius:10px; border-left:4px solid #16A34A;">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Info hasil pencarian --}}
    @if ($search)
        <div class="mb-3 text-muted small">
            <i class="bi bi-filter me-1"></i>
            Hasil pencarian: <strong class="text-dark">"{{ $search }}"</strong>
            — <strong>{{ $masyarakats->total() }}</strong> data ditemukan.
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Pengaduan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($masyarakats as $i => $item)
                        <tr>
                            <td class="text-muted">
                                {{ $masyarakats->firstItem() + $i }}
                            </td>
                            <td><code>{{ $item->nik }}</code></td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td class="text-muted">
                                {{ Str::limit($item->alamat, 35) }}
                            </td>
                            <td>{{ $item->telepon ?? '-' }}</td>
                            <td>
                                <span class="badge rounded-pill px-3" style="background:#FEE2E2;color:#DC2626;">
                                    {{ $item->pengaduans_count }} pengaduan
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('masyarakat.show', $item->id) }}" class="btn btn-sm text-white"
                                        style="background:#0EA5E9;border-radius:8px;" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('masyarakat.edit', $item->id) }}" class="btn btn-warning btn-sm"
                                        style="border-radius:8px;" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('masyarakat.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus data {{ $item->nama }}? Semua pengaduannya ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="border-radius:8px;"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                @if ($search)
                                    Tidak ada data cocok dengan
                                    <strong>"{{ $search }}"</strong>
                                @else
                                    Belum ada data masyarakat.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($masyarakats->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center"
                style="border-top:1px solid var(--border);">
                <small class="text-muted">
                    Menampilkan {{ $masyarakats->firstItem() }}–{{ $masyarakats->lastItem() }}
                    dari {{ $masyarakats->total() }} data
                </small>
                {{ $masyarakats->links() }}
            </div>
        @endif
    </div>

@endsection
