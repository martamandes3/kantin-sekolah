<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = [
        'nomor_antrean', 'id_pengguna', 'nama_pemesan', 'catatan', 
        'waktu_pesan', 'total_harga', 'status', 'estimasi_selesai'
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_pesanan');
    }
}
