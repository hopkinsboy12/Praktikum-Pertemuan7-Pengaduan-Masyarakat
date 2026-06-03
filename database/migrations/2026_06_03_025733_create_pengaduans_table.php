<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel masyarakats
            // onDelete('cascade') → jika masyarakat dihapus,
            // semua pengaduannya ikut terhapus otomatis
            $table->foreignId('masyarakat_id')
                ->constrained('masyarakats')
                ->onDelete('cascade');

            $table->string('judul');          // Judul pengaduan

            $table->text('pengaduan');        // Isi pengaduan lengkap

            // Kategori: hanya boleh salah satu dari pilihan ini
            $table->enum('kategori', [
                'Infrastruktur',
                'Pelayanan Publik',
                'Keamanan',
                'Lingkungan',
                'Lainnya'
            ]);

            $table->string('lokasi');         // Lokasi kejadian

            // Status pengaduan dengan nilai default 'Menunggu'
            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Selesai'
            ])->default('Menunggu');

            $table->date('tanggal');          // Tanggal kejadian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
