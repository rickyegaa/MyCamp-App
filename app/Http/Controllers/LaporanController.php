<?php

namespace App\Http\Controllers;

use App\Models\MonthlyTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', '');

        // 1. Data KPI Ringkasan
        $totalPenyewa = Schema::hasTable('penyewas') ? DB::table('penyewas')->count() : 0;
        $totalPeralatan = Schema::hasTable('peralatan') ? DB::table('peralatan')->count() : 0;
        $totalTransaksi = Schema::hasTable('penyewaan') ? DB::table('penyewaan')->whereYear('created_at', $tahun)->count() : 0;

        // Deteksi kolom harga/total pada tabel penyewaan & denda pada pengembalian
        $kolomTotalSewa = $this->detectColumn('penyewaan', ['total_harga', 'total_bayar', 'total_biaya', 'subtotal', 'grand_total']);
        $kolomDenda = $this->detectColumn('pengembalian', ['total_denda', 'denda', 'biaya_denda']);

        $totalPendapatanSewa = 0;
        if ($kolomTotalSewa) {
            $qSewa = DB::table('penyewaan')->whereYear('created_at', $tahun);
            if ($bulan !== '') {
                $qSewa->whereMonth('created_at', $bulan);
            }
            $totalPendapatanSewa = (float) $qSewa->sum($kolomTotalSewa);
        }

        $totalDenda = 0;
        if ($kolomDenda) {
            $qDenda = DB::table('pengembalian')->whereYear('created_at', $tahun);
            if ($bulan !== '') {
                $qDenda->whereMonth('created_at', $bulan);
            }
            $totalDenda = (float) $qDenda->sum($kolomDenda);
        }

        $totalPendapatan = $totalPendapatanSewa + $totalDenda;

        // 2. Grafik 1: Top 5 Peralatan Paling Sering Disewa
        $topAlatLabels = [];
        $topAlatData = [];

        if (Schema::hasTable('detail_penyewaan') && Schema::hasTable('peralatan')) {
            $kolomPkAlat = $this->detectColumn('peralatan', ['id', 'id_peralatan', 'id_alat']);
            $kolomFkAlat = $this->detectColumn('detail_penyewaan', ['peralatan_id', 'id_peralatan', 'alat_id', 'id_alat']);
            $kolomNamaAlat = $this->detectColumn('peralatan', ['nama_peralatan', 'nama_alat', 'nama']);
            $kolomJumlah = $this->detectColumn('detail_penyewaan', ['jumlah', 'qty', 'jumlah_sewa']);

            if ($kolomPkAlat && $kolomFkAlat && $kolomNamaAlat) {
                $aggExpr = $kolomJumlah ? "SUM(detail_penyewaan.{$kolomJumlah})" : "COUNT(*)";
                $topAlats = DB::table('detail_penyewaan')
                    ->join('peralatan', "detail_penyewaan.{$kolomFkAlat}", '=', "peralatan.{$kolomPkAlat}")
                    ->select("peralatan.{$kolomNamaAlat} as nama", DB::raw("{$aggExpr} as total_disewa"))
                    ->groupBy("peralatan.{$kolomPkAlat}", "peralatan.{$kolomNamaAlat}")
                    ->orderByDesc('total_disewa')
                    ->limit(5)
                    ->get();

                $topAlatLabels = $topAlats->pluck('nama')->toArray();
                $topAlatData = $topAlats->pluck('total_disewa')->map(fn ($v) => (int) $v)->toArray();
            }
        }

        if (empty($topAlatLabels)) {
            $topAlatLabels = ['Belum Ada Data Sewa'];
            $topAlatData = [0];
        }

        // 3. Grafik 2: Pendapatan Bulanan vs Target (Jan - Des) - Kompatibel SQLite & MySQL
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $pendapatanBulanan = array_fill(0, 12, 0);
        $targetBulanan = array_fill(0, 12, 0);

        $targets = MonthlyTarget::where('tahun', $tahun)->orderBy('bulan')->get();
        foreach ($targets as $t) {
            $targetBulanan[$t->bulan - 1] = (float) $t->target_pendapatan;
        }

        if ($kolomTotalSewa) {
            $revs = DB::table('penyewaan')
                ->select('created_at', $kolomTotalSewa)
                ->whereYear('created_at', $tahun)
                ->get();

            foreach ($revs as $r) {
                $blnIndex = (int) date('n', strtotime($r->created_at)) - 1;
                $pendapatanBulanan[$blnIndex] += (float) $r->{$kolomTotalSewa};
            }
        }

        if ($kolomDenda) {
            $dendas = DB::table('pengembalian')
                ->select('created_at', $kolomDenda)
                ->whereYear('created_at', $tahun)
                ->get();

            foreach ($dendas as $d) {
                $blnIndex = (int) date('n', strtotime($d->created_at)) - 1;
                $pendapatanBulanan[$blnIndex] += (float) $d->{$kolomDenda};
            }
        }

        // 4. Rincian Transaksi Penyewaan untuk Tabel Laporan
        $transaksis = collect();
        if (Schema::hasTable('penyewaan')) {
            $query = DB::table('penyewaan')->whereYear('created_at', $tahun);
            if ($bulan !== '') {
                $query->whereMonth('created_at', $bulan);
            }
            $transaksis = $query->orderByDesc('created_at')->get();
        }

        return view('laporan.index', compact(
            'tahun',
            'bulan',
            'totalPenyewa',
            'totalPeralatan',
            'totalTransaksi',
            'totalPendapatanSewa',
            'totalDenda',
            'totalPendapatan',
            'topAlatLabels',
            'topAlatData',
            'namaBulan',
            'pendapatanBulanan',
            'targetBulanan',
            'targets',
            'transaksis',
            'kolomTotalSewa'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bulan' => [
                'required',
                'integer',
                'min:1',
                'max:12',
                Rule::unique('monthly_targets')->where(fn ($q) => $q->where('tahun', $request->tahun)),
            ],
            'tahun' => 'required|integer|min:2020|max:2099',
            'target_pendapatan' => 'required|numeric|min:0',
            'catatan_evaluasi' => 'nullable|string|max:255',
        ], [
            'bulan.unique' => 'Target untuk bulan dan tahun tersebut sudah terdaftar.',
            'target_pendapatan.required' => 'Nominal target pendapatan wajib diisi.',
            'target_pendapatan.min' => 'Target pendapatan tidak boleh negatif.',
        ]);

        MonthlyTarget::create($validated);

        return redirect()->route('laporan.index', ['tahun' => $request->tahun])
            ->with('success', 'Target pendapatan bulanan berhasil ditambahkan.');
    }

    public function update(Request $request, MonthlyTarget $laporan)
    {
        $validated = $request->validate([
            'target_pendapatan' => 'required|numeric|min:0',
            'catatan_evaluasi' => 'nullable|string|max:255',
        ], [
            'target_pendapatan.required' => 'Nominal target pendapatan wajib diisi.',
            'target_pendapatan.min' => 'Target pendapatan tidak boleh negatif.',
        ]);

        $laporan->update($validated);

        return redirect()->route('laporan.index', ['tahun' => $laporan->tahun])
            ->with('success', 'Target & evaluasi bulanan berhasil diperbarui.');
    }

    public function destroy(MonthlyTarget $laporan)
    {
        $tahun = $laporan->tahun;
        $laporan->delete();

        return redirect()->route('laporan.index', ['tahun' => $tahun])
            ->with('success', 'Target bulanan berhasil dihapus.');
    }

    private function detectColumn(string $table, array $candidates): ?string
    {
        if (!Schema::hasTable($table)) {
            return null;
        }
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return null;
    }
}
