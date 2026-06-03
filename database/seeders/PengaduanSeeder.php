<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'masyarakat_id' => 1,
                'judul'         => 'Jalan Rusak Parah',
                'pengaduan'     => 'Jalan di depan RT 03 sudah berlubang besar dan membahayakan pengendara.',
                'kategori'      => 'Infrastruktur',
                'lokasi'        => 'Jl. Merdeka RT 03, Bandung',
                'status'        => 'Menunggu',
                'tanggal'       => '2025-01-10',
            ],
            [
                'masyarakat_id' => 1,
                'judul'         => 'Lampu Jalan Mati',
                'pengaduan'     => 'Lampu penerangan jalan di gang utama sudah mati selama 2 minggu.',
                'kategori'      => 'Infrastruktur',
                'lokasi'        => 'Gang Mawar, Bandung',
                'status'        => 'Diproses',
                'tanggal'       => '2025-01-15',
            ],
            [
                'masyarakat_id' => 2,
                'judul'         => 'Pelayanan KTP Lambat',
                'pengaduan'     => 'Pengurusan KTP di kantor kelurahan memakan waktu lebih dari 2 bulan.',
                'kategori'      => 'Pelayanan Publik',
                'lokasi'        => 'Kantor Kelurahan Sukasari',
                'status'        => 'Selesai',
                'tanggal'       => '2025-01-20',
            ],
            [
                'masyarakat_id' => 3,
                'judul'         => 'Sampah Menumpuk',
                'pengaduan'     => 'Tumpukan sampah di TPS belum diangkut selama 5 hari.',
                'kategori'      => 'Lingkungan',
                'lokasi'        => 'TPS Jl. Diponegoro',
                'status'        => 'Menunggu',
                'tanggal'       => '2025-02-01',
            ],
            [
                'masyarakat_id' => 4,
                'judul'         => 'Gangguan Keamanan Malam',
                'pengaduan'     => 'Sering terjadi pencurian kendaraan di area perumahan pada malam hari.',
                'kategori'      => 'Keamanan',
                'lokasi'        => 'Perumahan Griya Asri',
                'status'        => 'Diproses',
                'tanggal'       => '2025-02-05',
            ],
            [
                'masyarakat_id' => 5,
                'judul'         => 'Drainase Tersumbat',
                'pengaduan'     => 'Saluran drainase tersumbat menyebabkan banjir saat hujan deras.',
                'kategori'      => 'Lingkungan',
                'lokasi'        => 'Jl. Gatot Subroto RT 07',
                'status'        => 'Selesai',
                'tanggal'       => '2025-02-10',
            ],
        ];

        foreach ($data as $item) {
            Pengaduan::create($item);
        }
    }
}
