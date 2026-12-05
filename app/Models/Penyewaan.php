<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';
    protected $primaryKey = 'id_penyewaan';
    public $timestamps = false;

    protected $fillable = [
        'kode_transaksi',
        'penyewa_id',
        'akun_id',
        'tanggal_sewa',
        'tanggal_rencana_kembali',
        'durasi_hari',
        'total_biaya',
        'metode_pembayaran',
        'status',
    ];

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id', 'id_penyewa');
    }

    public function details()
    {
        return $this->hasMany(DetailPenyewaan::class, 'penyewaan_id', 'id_penyewaan');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'penyewaan_id', 'id_penyewaan');
    }
}