<?php

namespace Database\Seeders;

use App\Models\MonthlyTarget;
use Illuminate\Database\Seeder;

class MonthlyTargetSeeder extends Seeder
{
    public function run(): void
    {
        $targets = [
            ['bulan' => 10, 'tahun' => 2026, 'target_pendapatan' => 5000000, 'catatan_evaluasi' => 'Musim pendakian akhir pekan ramai'],
            ['bulan' => 11, 'tahun' => 2026, 'target_pendapatan' => 6000000, 'catatan_evaluasi' => 'Fokus promo paket bundling tenda'],
            ['bulan' => 12, 'tahun' => 2026, 'target_pendapatan' => 8500000, 'catatan_evaluasi' => 'Peak season libur akhir tahun'],
        ];

        foreach ($targets as $target) {
            MonthlyTarget::updateOrCreate(
                ['bulan' => $target['bulan'], 'tahun' => $target['tahun']],
                $target
            );
        }
    }
}
