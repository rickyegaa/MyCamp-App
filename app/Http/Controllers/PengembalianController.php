<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peralatan;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $pengembalianList = Pengembalian::with(['penyewaan.penyewa', 'penyewaan.details.peralatan'])
            ->orderByDesc('id_pengembalian')
            ->get();

        $penyewaanAktif = Penyewaan::with(['penyewa', 'details.peralatan'])
            ->where('status', 'disewa')
            ->orderByDesc('id_penyewaan')
            ->get();

        $selectedPenyewaanId = $request->query('penyewaan_id');

        return view('pengembalian.index', compact('pengembalianList', 'penyewaanAktif', 'selectedPenyewaanId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewaan_id'           => 'required|exists:penyewaan,id_penyewaan',
            'tanggal_aktual_kembali' => 'required|date',
            'denda_kerusakan'        => 'nullable|numeric|min:0',
            'metode_pembayaran'      => 'nullable|string|max:50',
            'keterangan'             => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $penyewaan = Penyewaan::with('details')->lockForUpdate()->findOrFail($request->penyewaan_id);

                if ($penyewaan->status !== 'disewa') {
                    throw new \Exception('Transaksi ini sudah pernah dikembalikan sebelumnya.');
                }

                $tglRencana = Carbon::parse($penyewaan->tanggal_rencana_kembali)->startOfDay();
                $tglAktual = Carbon::parse($request->tanggal_aktual_kembali)->startOfDay();

                $hariTerlambat = $tglAktual->gt($tglRencana)
                    ? (int) $tglRencana->diffInDays($tglAktual)
                    : 0;

                $tarifDendaPerHari = 25000;
                $dendaTerlambat = $hariTerlambat * $tarifDendaPerHari;
                $dendaKerusakan = (float) ($request->denda_kerusakan ?? 0);
                $totalDenda = $dendaTerlambat + $dendaKerusakan;

                $metodeBayar = $totalDenda > 0
                    ? ($request->metode_pembayaran ?: 'Tunai')
                    : 'Tanpa Denda';

                $dataPengembalian = [
                    'penyewaan_id'           => $penyewaan->id_penyewaan,
                    'akun_id'                => Auth::user()->id_akun ?? Auth::id() ?? 1,
                    'tanggal_aktual_kembali' => $tglAktual->toDateString(),
                    'hari_terlambat'         => $hariTerlambat,
                    'denda_terlambat'        => $dendaTerlambat,
                    'denda_kerusakan'        => $dendaKerusakan,
                    'total_denda'            => $totalDenda,
                    'metode_pembayaran'      => $metodeBayar,
                    'keterangan'             => $request->keterangan,
                ];

                $kolomTabel = Schema::getColumnListing('pengembalian');
                Pengembalian::create(
                    array_intersect_key($dataPengembalian, array_flip($kolomTabel))
                );

                // Pulihkan stok peralatan yang disewa
                foreach ($penyewaan->details as $detail) {
                    Peralatan::where('id_peralatan', $detail->peralatan_id)
                        ->increment('stok_tersedia', $detail->jumlah);
                }

                // Ubah status transaksi menjadi selesai
                $penyewaan->update(['status' => 'selesai']);
            });

            return redirect()->route('pengembalian.index')
                ->with('success', 'Pengembalian berhasil diproses dan stok perlengkapan telah dipulihkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function cetak($id)
    {
        $pengembalian = Pengembalian::with(['penyewaan.penyewa', 'penyewaan.details.peralatan'])->findOrFail($id);
        return view('pengembalian.cetak', compact('pengembalian'));
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pengembalian = Pengembalian::with('penyewaan.details')->findOrFail($id);

                if ($pengembalian->penyewaan) {
                    foreach ($pengembalian->penyewaan->details as $detail) {
                        Peralatan::where('id_peralatan', $detail->peralatan_id)
                            ->decrement('stok_tersedia', $detail->jumlah);
                    }
                    $pengembalian->penyewaan->update(['status' => 'disewa']);
                }

                $pengembalian->delete();
            });

            return redirect()->route('pengembalian.index')
                ->with('success', 'Riwayat pengembalian berhasil dihapus dan status transaksi kembali disewa.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus riwayat pengembalian: ' . $e->getMessage());
        }
    }
}