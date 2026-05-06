<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    public function index(Request $request)
    {
        // Ambil keyword dari URL (?search=...)
        $search = $request->input('search');

        $masyarakats = Masyarakat::when($search, function ($query) use ($search) {
            // Cari di semua kolom yang relevan
            $query->where('nomor_ktp', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%")
                ->orWhere('jenis_kelamin', 'like', "%{$search}%");
        })
            ->paginate(10)
            // Tambahkan keyword ke link pagination agar tidak hilang saat pindah halaman
            ->appends(['search' => $search]);

        return view('masyarakat.index', compact('masyarakats', 'search'));
    }
    public function show(int $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);
        return view('masyarakat.show', compact('masyarakat'));
    }
    public function create()
    {
        return view('masyarakat.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nomor_kk'      => 'required|digits:16',
            'nomor_ktp'     => 'required|digits:16|unique:masyarakats,nomor_ktp',
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        Masyarakat::create($request->only([
            'nomor_kk',
            'nomor_ktp',
            'nama',
            'alamat',
            'jenis_kelamin',
        ]));

        return redirect()->route('masyarakat.index')
            ->with('success', 'Data masyarakat berhasil ditambahkan.');
    }
    public function edit(int $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);
        return view('masyarakat.edit', compact('masyarakat'));
    }
    public function update(Request $request, int $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        $request->validate([
            'nomor_kk'      => 'required|digits:16',
            'nomor_ktp'     => 'required|digits:16|unique:masyarakats,nomor_ktp,' . $id,
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        $masyarakat->update($request->only([
            'nomor_kk',
            'nomor_ktp',
            'nama',
            'alamat',
            'jenis_kelamin',
        ]));

        return redirect()->route('masyarakat.index')
            ->with('success', 'Data masyarakat berhasil diperbarui.');
    }
    public function destroy(int $id)
    {
        $masyarakat = Masyarakat::findOrFail($id); // delete() → hapus baris data dari tabel

        $masyarakat->delete();

        return redirect()->route('masyarakat.index')
            ->with('success', 'Data masyarakat berhasil dihapus.');
    }
}
