<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Masyarakat;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ================================
    // READ - Tampilkan semua pengaduan
    // ================================
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $pengaduans = Pengaduan::with('masyarakat')
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('masyarakat', function ($q) use ($search) {
                        // orWhereHas → filter berdasarkan kolom di tabel relasi
                        // mencari nama pelapor dari tabel masyarakats
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })
            ->when($status, function ($query) use ($status) {
                // Filter tambahan berdasarkan status
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search, 'status' => $status]);

        return view('pengaduan.index', compact('pengaduans', 'search', 'status'));
    }

    // ================================
    // READ - Detail pengaduan
    // ================================
    public function show(int $id)
    {
        // with('masyarakat') → eager load data pelapor sekaligus
        $pengaduan = Pengaduan::with('masyarakat')->findOrFail($id);

        return view('pengaduan.show', compact('pengaduan'));
    }

    // ================================
    // CREATE - Form tambah pengaduan
    // ================================
    public function create()
    {
        // Kirim daftar masyarakat untuk pilihan dropdown pelapor
        $masyarakats = Masyarakat::orderBy('nama')->get();

        return view('pengaduan.create', compact('masyarakats'));
    }

    // ================================
    // CREATE - Simpan pengaduan baru
    // ================================
    public function store(Request $request)
    {
        $request->validate([
            'masyarakat_id' => 'required|exists:masyarakats,id',
            'judul'         => 'required|string|max:255',
            'pengaduan'     => 'required|string',
            'kategori'      => 'required|in:Infrastruktur,Pelayanan Publik,Keamanan,Lingkungan,Lainnya',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'status'        => 'required|in:Menunggu,Diproses,Selesai',
        ], [
            'masyarakat_id.required' => 'Pelapor wajib dipilih.',
            'masyarakat_id.exists'   => 'Pelapor tidak ditemukan.',
            'judul.required'         => 'Judul wajib diisi.',
            'pengaduan.required'     => 'Isi pengaduan wajib diisi.',
            'kategori.required'      => 'Kategori wajib dipilih.',
            'lokasi.required'        => 'Lokasi wajib diisi.',
            'tanggal.required'       => 'Tanggal wajib diisi.',
        ]);

        Pengaduan::create($request->only([
            'masyarakat_id',
            'judul',
            'pengaduan',
            'kategori',
            'lokasi',
            'status',
            'tanggal'
        ]));

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil ditambahkan.');
    }

    // ================================
    // UPDATE - Form edit pengaduan
    // ================================
    public function edit(int $id)
    {
        $pengaduan   = Pengaduan::findOrFail($id);
        $masyarakats = Masyarakat::orderBy('nama')->get();

        return view('pengaduan.edit', compact('pengaduan', 'masyarakats'));
    }

    // ================================
    // UPDATE - Simpan perubahan
    // ================================
    public function update(Request $request, int $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'masyarakat_id' => 'required|exists:masyarakats,id',
            'judul'         => 'required|string|max:255',
            'pengaduan'     => 'required|string',
            'kategori'      => 'required|in:Infrastruktur,Pelayanan Publik,Keamanan,Lingkungan,Lainnya',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'status'        => 'required|in:Menunggu,Diproses,Selesai',
        ]);

        $pengaduan->update($request->only([
            'masyarakat_id',
            'judul',
            'pengaduan',
            'kategori',
            'lokasi',
            'status',
            'tanggal'
        ]));

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    // ================================
    // DELETE - Hapus pengaduan
    // ================================
    public function destroy(int $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->delete();

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}
