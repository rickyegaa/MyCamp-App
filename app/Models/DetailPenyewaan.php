<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'penyewaan_id',
        'peralatan_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class, 'penyewaan_id', 'id_penyewaan');
    }

    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class, 'peralatan_id', 'id_peralatan');
    }
}