<?php

namespace App\Http\Controllers;

use App\Models\DetailPenyewaan;
use App\Models\Peralatan;
use App\Models\Penyewa;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaanList = Penyewaan::with(['penyewa', 'details.peralatan'])
            ->orderByDesc('id_penyewaan')
            ->get();

        $penyewaList = Penyewa::orderBy('nama_lengkap')->get();
        $peralatanList = Peralatan::where('stok_tersedia', '>', 0)
            ->orderBy('nama_alat')
            ->get();

        return view('penyewaan.index', compact('penyewaanList', 'penyewaList', 'peralatanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id'              => 'required|exists:penyewa,id_penyewa',
            'peralatan_id'            => 'required|exists:peralatan,id_peralatan',
            'tanggal_sewa'            => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'jumlah'                  => 'required|integer|min:1',
            'metode_pembayaran'       => 'required|string|max:50',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $alat = Peralatan::lockForUpdate()->findOrFail($request->peralatan_id);

                if ($alat->stok_tersedia < $request->jumlah) {
                    throw new \Exception("Stok {$alat->nama_alat} tidak mencukupi (tersedia: {$alat->stok_tersedia} unit).");
                }

                $tglSewa = Carbon::parse($request->tanggal_sewa);
                $tglKembali = Carbon::parse($request->tanggal_rencana_kembali);
                $durasiHari = max(1, (int) $tglSewa->diffInDays($tglKembali));

                $hargaSatuan = $alat->harga_sewa_per_hari ?? 0;
                $subtotal = $hargaSatuan * $request->jumlah * $durasiHari;
                $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

                $kolomTglKembali = Schema::hasColumn('penyewaan', 'tanggal_kembali_rencana')
                    ? 'tanggal_kembali_rencana'
                    : 'tanggal_rencana_kembali';

                $dataPenyewaan = [
                    'kode_transaksi'    => $kodeTransaksi,
                    'penyewa_id'        => $request->penyewa_id,
                    'akun_id'           => Auth::user()->id_akun ?? Auth::id() ?? 1,
                    'tanggal_sewa'      => $tglSewa->toDateString(),
                    $kolomTglKembali    => $tglKembali->toDateString(),
                    'durasi_hari'       => $durasiHari,
                    'total_biaya'       => $subtotal,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status'            => 'disewa',
                ];

                $kolomTabel = Schema::getColumnListing('penyewaan');
                $penyewaan = Penyewaan::create(
                    array_intersect_key($dataPenyewaan, array_flip($kolomTabel))
                );

                DetailPenyewaan::create([
                    'penyewaan_id' => $penyewaan->id_penyewaan,
                    'peralatan_id' => $alat->id_peralatan,
                    'jumlah'       => $request->jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal'     => $subtotal,
                ]);

                $alat->decrement('stok_tersedia', $request->jumlah);
            });

            return redirect()->route('penyewaan.index')
                ->with('success', 'Transaksi penyewaan berhasil dibuat dan pembayaran tercatat.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function cetak($id)
    {
        $penyewaan = Penyewaan::with(['penyewa', 'details.peralatan'])->findOrFail($id);
        return view('penyewaan.cetak', compact('penyewaan'));
    }

    public function destroy($id)
    {
        try {
            $penyewaan = Penyewaan::with('details')
                ->where('id_penyewaan', $id)
                ->first();

            if (!$penyewaan) {
                return redirect()->route('penyewaan.index')
                    ->with('success', 'Data transaksi sudah terhapus.');
            }

            DB::transaction(function () use ($penyewaan) {
                if ($penyewaan->status === 'disewa') {
                    foreach ($penyewaan->details as $detail) {
                        Peralatan::where('id_peralatan', $detail->peralatan_id)
                            ->increment('stok_tersedia', $detail->jumlah);
                    }
                }

                $penyewaan->delete();
            });

            return redirect()->route('penyewaan.index')
                ->with('success', 'Transaksi berhasil dihapus dan stok telah dipulihkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}