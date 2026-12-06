<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengembalian {{ $pengembalian->penyewaan->kode_transaksi ?? '' }} — MyCamp</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f3efe8; margin: 0; padding: 24px; color: #1f1b16; }
        .sheet {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e4dccd;
            border-radius: 14px;
            padding: 32px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #4a3516;
            padding-bottom: 18px;
            margin-bottom: 22px;
        }
        .brand h1 { margin: 0; font-size: 22px; color: #4a3516; letter-spacing: -0.02em; }
        .brand p { margin: 4px 0 0; font-size: 12px; color: #6e655c; }
        .meta { text-align: right; font-size: 12px; }
        .meta .kode { font-size: 15px; font-weight: 700; color: #4a3516; }
        .grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            background: #faf7f2;
            border: 1px solid #ece5d8;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 13px;
        }
        .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #8c8276; font-weight: 700; margin-bottom: 3px; }
        .val { font-weight: 600; color: #1f1b16; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 13px; }
        th {
            background: #f6f2ea;
            color: #595147;
            text-align: left;
            padding: 10px 12px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e4dccd;
        }
        td { padding: 11px 12px; border-bottom: 1px solid #f0eae0; }
        .text-right { text-align: right; }
        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #4a3516;
            color: #ffffff;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
        }
        .badge-pay {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            background: #efe8da;
            color: #4a3516;
            font-weight: 700;
            font-size: 12px;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 12px;
            color: #6e655c;
            border-top: 1px dashed #d9d0c0;
            padding-top: 16px;
        }
        .actions {
            max-width: 680px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .btn {
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #d9d0c0;
            background: #fff;
            color: #1f1b16;
        }
        .btn-primary { background: #4a3516; color: #fff; border-color: #4a3516; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none !important; }
            .sheet { border: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">
@php
    $sewa = $pengembalian->penyewaan;
    $kode = $sewa->kode_transaksi ?? ('TRX-' . str_pad($pengembalian->penyewaan_id, 4, '0', STR_PAD_LEFT));
    $tglRencana = $sewa->tanggal_rencana_kembali ? \Carbon\Carbon::parse($sewa->tanggal_rencana_kembali)->format('d M Y') : '-';
    $tglAktual = \Carbon\Carbon::parse($pengembalian->tanggal_aktual_kembali)->format('d M Y');
    $totalDenda = $pengembalian->total_denda ?? 0;
    $metode = $pengembalian->metode_pembayaran ?? ($totalDenda > 0 ? 'Tunai' : 'Tanpa Denda');
@endphp

<div class="actions">
    <a href="{{ route('pengembalian.index') }}" class="btn">&larr; Kembali ke Pengembalian</a>
    <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
</div>

<div class="sheet">
    <div class="header">
        <div class="brand">
            <h1>MYCAMP RENTAL</h1>
            <p>Bukti Verifikasi Pengembalian Perlengkapan</p>
        </div>
        <div class="meta">
            <div class="kode">{{ $kode }}</div>
            <div>Tanggal Verifikasi: {{ now()->format('d M Y, H:i') }}</div>
            <div style="margin-top: 6px;">
                <span class="badge-pay">{{ $totalDenda > 0 ? 'Bayar Denda: ' . $metode : 'Status: Tepat Waktu / Lunas' }}</span>
            </div>
        </div>
    </div>

    <div class="grid-info">
        <div>
            <div class="label">Data Penyewa</div>
            <div class="val">{{ $sewa->penyewa->nama_lengkap ?? '-' }}</div>
            <div style="font-size: 12px; color: #595147;">NIK/KTM: {{ $sewa->penyewa->nik_ktm ?? '-' }}</div>
            <div style="font-size: 12px; color: #595147;">Telp/WA: {{ $sewa->penyewa->telepon ?? '-' }}</div>
        </div>
        <div>
            <div class="label">Waktu Pengembalian</div>
            <div class="val">Rencana: {{ $tglRencana }}</div>
            <div style="font-size: 12px; color: #595147;">Aktual Kembali: <strong>{{ $tglAktual }}</strong></div>
            <div style="font-size: 12px; color: #595147;">Keterlambatan: <strong>{{ $pengembalian->hari_terlambat ?? 0 }} Hari</strong></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Perlengkapan Dikembalikan</th>
                <th class="text-right">Jumlah</th>
                <th>Catatan Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sewa->details ?? [] as $det)
                <tr>
                    <td><strong>{{ $det->peralatan->nama_alat ?? 'Perlengkapan' }}</strong></td>
                    <td class="text-right">{{ $det->jumlah }} unit</td>
                    <td>{{ $pengembalian->keterangan ?: 'Baik & Lengkap' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>Rincian Biaya Denda</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Denda Keterlambatan ({{ $pengembalian->hari_terlambat ?? 0 }} hari &times; Rp 25.000)</td>
                <td class="text-right">Rp {{ number_format($pengembalian->denda_terlambat ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Denda Kerusakan / Kehilangan Alat</td>
                <td class="text-right">Rp {{ number_format($pengembalian->denda_kerusakan ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <div>
            <div style="font-size: 11px; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.05em;">Total Denda ({{ $metode }})</div>
            <div style="font-size: 12px; opacity: 0.9;">Status Transaksi: SELESAI & STOK DIPULIHKAN</div>
        </div>
        <div style="font-size: 22px; font-weight: 700;">
            Rp {{ number_format($totalDenda, 0, ',', '.') }}
        </div>
    </div>

    <div class="footer">
        <div>
            <strong>Keterangan:</strong><br>
            Seluruh perlengkapan telah diperiksa dan diterima kembali oleh petugas.
        </div>
        <div style="text-align: center;">
            Petugas Verifikator,<br><br><br>
            <strong>({{ auth()->user()->nama_lengkap ?? 'Admin MyCamp' }})</strong>
        </div>
    </div>
</div>

</body>
</html>