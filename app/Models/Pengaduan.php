<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';

    protected $fillable = [
        'masyarakat_id',
        'judul',
        'pengaduan',
        'kategori',
        'lokasi',
        'status',
        'tanggal',
    ];

    // Cast kolom tanggal agar otomatis jadi objek Carbon
    // sehingga bisa diformat: $pengaduan->tanggal->format('d M Y')
    protected $casts = [
        'tanggal' => 'date',
    ];

    // ==============================
    // RELASI: Satu pengaduan
    // dimiliki oleh SATU masyarakat
    // ==============================
    public function masyarakat()
    {
        // belongsTo → "saya milik satu masyarakat"
        // Laravel otomatis tahu foreign key-nya adalah masyarakat_id
        return $this->belongsTo(Masyarakat::class);
    }
}
