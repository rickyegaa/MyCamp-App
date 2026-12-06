<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    public $timestamps = false;

    protected $fillable = [
        'penyewaan_id',
        'akun_id',
        'tanggal_aktual_kembali',
        'hari_terlambat',
        'denda_terlambat',
        'denda_kerusakan',
        'total_denda',
        'metode_pembayaran',
        'keterangan',
    ];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class, 'penyewaan_id', 'id_penyewaan');
    }

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'akun_id', 'id_akun');
    }
}