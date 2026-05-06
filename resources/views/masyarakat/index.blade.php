@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">

                {{-- ===== HEADER: Judul + Search + Tombol ===== --}}
                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">

                    {{-- Kiri: Judul --}}
                    <h4 class="fw-bold mb-0 me-auto" style="color:#3b5bdb;">
                        <i class="bi bi-people-fill me-2"></i>Data Masyarakat
                    </h4>

                    {{-- Tengah: Search Bar --}}
                    <form action="{{ route('masyarakat.index') }}" method="GET" class="d-flex align-items-center gap-2">

                        <div class="input-group shadow-sm" style="width: 340px;">
                            {{-- Icon search di dalam input --}}
                            <span class="input-group-text bg-white border-end-0"
                                style="border-radius: 10px 0 0 10px; border-color:#dee2e6;">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                class="form-control border-start-0 border-end-0 px-2" style="border-color:#dee2e6;"
                                placeholder="Cari nomor KTP, nama, alamat...">
                            {{-- Tombol Search --}}
                            <button type="submit" class="btn btn-primary border-0" style="border-radius: 0 10px 10px 0;">
                                Cari
                            </button>
                        </div>

                        {{-- Tombol Reset: hanya muncul jika search aktif --}}
                        @if ($search)
                            <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary shadow-sm"
                                style="border-radius:10px;" title="Reset pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif

                    </form>

                    {{-- Kanan: Tombol Tambah --}}
                    <a href="{{ route('masyarakat.create') }}" class="btn btn-primary shadow-sm"
                        style="border-radius:10px; white-space:nowrap;">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Data
                    </a>

                </div>

                {{-- Pesan sukses --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" style="border-radius:10px;"
                        role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Info hasil pencarian --}}
                @if ($search)
                    <div class="mb-3 text-muted small">
                        <i class="bi bi-filter me-1"></i>
                        Menampilkan hasil pencarian untuk:
                        <strong class="text-dark">"{{ $search }}"</strong>
                        — ditemukan <strong>{{ $masyarakats->total() }}</strong> data.
                    </div>
                @endif

                {{-- ===== TABEL ===== --}}
                <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead style="background-color: #3b5bdb !important;">
                                <tr>
                                    <th class="text-white py-3 px-3" style="background-color: #3b5bdb !important;">#</th>
                                    <th class="text-white py-3" style="background-color: #3b5bdb !important;">Nomor KTP</th>
                                    <th class="text-white py-3" style="background-color: #3b5bdb !important;">Nama</th>
                                    <th class="text-white py-3" style="background-color: #3b5bdb !important;">Alamat</th>
                                    <th class="text-white py-3" style="background-color: #3b5bdb !important;">Jenis Kelamin
                                    </th>
                                    <th class="text-white py-3" style="background-color: #3b5bdb !important;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($masyarakats as $index => $item)
                                    <tr>
                                        <td class="text-muted">{{ $masyarakats->firstItem() + $index }}</td>
                                        <td><code>{{ $item->nomor_ktp }}</code></td>
                                        <td class="fw-semibold">{{ $item->nama }}</td>
                                        <td class="text-muted">{{ Str::limit($item->alamat, 40) }}</td>
                                        <td>
                                            <span
                                                class="badge rounded-pill px-3 py-2
                                        {{ $item->jenis_kelamin == 'Laki-laki' ? 'bg-primary' : 'bg-danger' }}">
                                                {{ $item->jenis_kelamin }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('masyarakat.show', $item->id) }}"
                                                    class="btn btn-info btn-sm text-white" style="border-radius:8px;">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('masyarakat.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm" style="border-radius:8px;">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('masyarakat.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data {{ $item->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        style="border-radius:8px;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                            @if ($search)
                                                Tidak ada data yang cocok dengan
                                                <strong>"{{ $search }}"</strong>.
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
                            style="border-top: 1px solid #f0f0f0;">
                            <small class="text-muted">
                                Menampilkan {{ $masyarakats->firstItem() }}–{{ $masyarakats->lastItem() }}
                                dari {{ $masyarakats->total() }} data
                            </small>
                            {{ $masyarakats->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
