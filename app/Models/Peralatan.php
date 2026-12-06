<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $table = 'peralatan';
    protected $primaryKey = 'id_peralatan';
    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'kode_alat',
        'nama_alat',
        'harga_sewa_per_hari',
        'stok_total',
        'stok_tersedia',
        'status_kondisi',
        'foto',
    ];
}