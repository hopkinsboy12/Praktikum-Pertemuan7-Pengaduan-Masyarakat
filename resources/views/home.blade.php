@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Welcome Section --}}
    <div class="text-center mb-5 mt-3">
        <h2 class="fw-bold" style="color:#991b1b;">
            Selamat Datang, {{ Auth::user()->name }} 👋
        </h2>
        <p class="text-muted fs-5">Kelola data masyarakat dengan mudah dan cepat.</p>
    </div>

    {{-- Card Menu --}}
    <div class="row justify-content-center g-4">

        {{-- Card Data Masyarakat --}}
        <div class="col-md-4">
            <a href="{{ route('masyarakat.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center p-4"
                     style="border-radius:16px; transition:transform 0.2s, box-shadow 0.2s;"
                     onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 12px 30px rgba(59,91,219,0.15)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
                    <div class="mb-3">
                        <div style="width:64px;height:64px;background:#eef2ff;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                            <i class="bi bi-people-fill" style="font-size:1.8rem;color:#3b5bdb;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1" style="color:#212529;">Data Masyarakat</h5>
                    <p class="text-muted small mb-0">Lihat, tambah, edit, dan hapus data masyarakat.</p>
                </div>
            </a>
        </div>

        {{-- Card Kontak --}}
        <div class="col-md-4">
            <a href="#" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center p-4"
                     style="border-radius:16px; transition:transform 0.2s, box-shadow 0.2s;"
                     onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 12px 30px rgba(16,185,129,0.15)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
                    <div class="mb-3">
                        <div style="width:64px;height:64px;background:#ecfdf5;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                            <i class="bi bi-envelope-fill" style="font-size:1.8rem;color:#10b981;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1" style="color:#212529;">Kontak</h5>
                    <p class="text-muted small mb-0">Hubungi kami untuk informasi lebih lanjut.</p>
                </div>
            </a>
        </div>

        {{-- Card Profil Admin --}}
        <div class="col-md-4">
            <a href="#" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center p-4"
                     style="border-radius:16px; transition:transform 0.2s, box-shadow 0.2s;"
                     onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 12px 30px rgba(245,158,11,0.15)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
                    <div class="mb-3">
                        <div style="width:64px;height:64px;background:#fffbeb;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                            <i class="bi bi-person-badge-fill" style="font-size:1.8rem;color:#f59e0b;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1" style="color:#212529;">Profil Admin</h5>
                    <p class="text-muted small mb-0">Lihat dan kelola informasi akun kamu.</p>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection