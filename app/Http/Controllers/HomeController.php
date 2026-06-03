<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use App\Models\Pengaduan;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Statistik untuk card dashboard
        // count() → hitung total baris
        $totalMasyarakat      = Masyarakat::count();
        $totalPengaduan       = Pengaduan::count();
        $pengaduanDiproses    = Pengaduan::where('status', 'Diproses')->count();
        $pengaduanSelesai     = Pengaduan::where('status', 'Selesai')->count();
        $pengaduanMenunggu    = Pengaduan::where('status', 'Menunggu')->count();

        // 5 pengaduan terbaru untuk ditampilkan di dashboard
        $pengaduanTerbaru = Pengaduan::with('masyarakat')
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact(
            'totalMasyarakat',
            'totalPengaduan',
            'pengaduanDiproses',
            'pengaduanSelesai',
            'pengaduanMenunggu',
            'pengaduanTerbaru'
        ));
    }
}
