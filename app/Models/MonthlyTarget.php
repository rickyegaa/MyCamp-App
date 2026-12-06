<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulan',
        'tahun',
        'target_pendapatan',
        'catatan_evaluasi',
    ];
}
