<?php

namespace App\Http\Controllers;

use App\Models\MonthlyTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulanIni = (int) date('n');

        // 1. Statistik Ringkasan (KPI Cards)
        $totalPenyewa = Schema::hasTable('penyewas') ? DB::table('penyewas')->count() : 0;
        $totalAlat = Schema::hasTable('alats') ? DB::table('alats')->count() : 0;

        $totalTransaksi = 0;
        $pendapatanBulanIni = 0;

        if (Schema::hasTable('transaksis')) {
            $totalTransaksi = DB::table('transaksis')->count();
            $pendapatanBulanIni = DB::table('transaksis')
                ->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulanIni)
                ->sum('total_bayar');
        }

        // Target bulan ini dari modul kita
        $targetBulanIni = MonthlyTarget::where('tahun', $tahun)
            ->where('bulan', $bulanIni)
            ->value('target_pendapatan') ?? 0;

        // 2. Data Grafik 1: Alat Paling Sering Disewa
        $topAlatLabels = [];
        $topAlatData = [];

        if (Schema::hasTable('detail_transaksis') && Schema::hasTable('alats')) {
            $topAlats = DB::table('detail_transaksis')
                ->join('alats', 'detail_transaksis.alat_id', '=', 'alats.id')
                ->select('alats.nama_alat', DB::raw('SUM(detail_transaksis.jumlah) as total_disewa'))
                ->groupBy('alats.id', 'alats.nama_alat')
                ->orderByDesc('total_disewa')
                ->limit(5)
                ->get();

            $topAlatLabels = $topAlats->pluck('nama_alat')->toArray();
            $topAlatData = $topAlats->pluck('total_disewa')->toArray();
        } else {
            // Data fallback sementara sebelum branch katalog & transaksi di-merge
            $topAlatLabels = ['Tenda Kapasitas 4P', 'Carrier 60L', 'Sleeping Bag', 'Kompor Portable', 'Matras Foil'];
            $topAlatData = [0, 0, 0, 0, 0];
        }

        // 3. Data Grafik 2: Pendapatan Bulanan vs Target (Jan - Des)
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $pendapatanBulanan = array_fill(0, 12, 0);
        $targetBulanan = array_fill(0, 12, 0);

        $targets = MonthlyTarget::where('tahun', $tahun)->get();
        foreach ($targets as $t) {
            $targetBulanan[$t->bulan - 1] = (float) $t->target_pendapatan;
        }

        if (Schema::hasTable('transaksis')) {
            $revenues = DB::table('transaksis')
                ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(total_bayar) as total'))
                ->whereYear('created_at', $tahun)
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->get();

            foreach ($revenues as $rev) {
                $pendapatanBulanan[$rev->bulan - 1] = (float) $rev->total;
            }
        }

        return view('dashboard.index', compact(
            'tahun',
            'totalPenyewa',
            'totalAlat',
            'totalTransaksi',
            'pendapatanBulanIni',
            'targetBulanIni',
            'topAlatLabels',
            'topAlatData',
            'namaBulan',
            'pendapatanBulanan',
            'targetBulanan'
        ));
    }
}
