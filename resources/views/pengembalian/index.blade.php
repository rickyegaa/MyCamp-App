@extends('layouts.app')

@section('title', 'Pengembalian – MyCamp')
@section('breadcrumb', 'Pengembalian')

@section('content')
@php
    $dataKembali = $pengembalianList ?? collect();
    $jumlahData = $dataKembali->count();
    $selectedSewaId = request('penyewaan_id');
@endphp

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 1.5rem; color: #1F1915; letter-spacing: -0.02em;">
            Pengembalian
        </h1>
        <p class="mb-0" style="font-size: 0.88rem; color: #7A7267;">
            Verifikasi pengembalian perlengkapan, hitung denda otomatis, pembayaran denda, dan cetak bukti PDF.
        </p>
    </div>

    <button type="button" class="btn d-inline-flex align-items-center gap-2 text-white fw-semibold"
        style="background-color: #4A3516; border-radius: 10px; padding: 0.6rem 1.15rem; font-size: 0.88rem;"
        data-bs-toggle="modal" data-bs-target="#modalTambahPengembalian">
        <i class="bi bi-plus-lg"></i>
        <span>Proses Pengembalian</span>
    </button>
</div>

<!-- Kartu Utama Tabel -->
<div class="bg-white" style="border: 1px solid #EAE3D9; border-radius: 14px; overflow: hidden;">
    <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="position-relative flex-grow-1" style="max-width: 460px;">
            <i class="bi bi-search position-absolute" style="left: 13px; top: 50%; transform: translateY(-50%); color: #9A9287; font-size: 0.85rem;"></i>
            <input type="text" id="searchPengembalian" class="form-control"
                placeholder="Cari kode transaksi atau nama penyewa..."
                style="padding-left: 2.2rem; border-color: #E2DBD0; border-radius: 9px; font-size: 0.86rem;">
        </div>

        <span style="font-size: 0.83rem; color: #7A7267;">
            <strong id="jumlahTampilKembali" style="color: #1F1915;">{{ $jumlahData }}</strong> pengembalian
        </span>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle" id="tabelPengembalian">
            <thead>
                <tr style="background-color: #FBF9F5; border-top: 1px solid #EAE3D9; border-bottom: 1px solid #EAE3D9;">
                    <th class="ps-4 py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em; width: 60px;">NO</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">KODE SEWA</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">NAMA PENYEWA</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">TGL KEMBALI</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">KETERLAMBATAN</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">DENDA & BAYAR</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">KONDISI ALAT</th>
                    <th class="pe-4 py-3 text-end" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataKembali as $index => $item)
                    @php
                        $idKembali = $item->id_pengembalian ?? $item->id;
                        $sewa = $item->penyewaan;
                        $kode = $sewa->kode_transaksi ?? ('TRX-' . str_pad($item->penyewaan_id, 4, '0', STR_PAD_LEFT));
                        $namaPenyewa = $sewa->penyewa->nama_lengkap ?? '-';
                        $tglAktual = $item->tanggal_aktual_kembali;
                        $tglAktualFmt = $tglAktual ? \Carbon\Carbon::parse($tglAktual)->format('d M Y') : '-';
                        $hariTelat = $item->hari_terlambat ?? 0;
                        $totalDenda = $item->total_denda ?? 0;
                        $metodeBayar = $item->metode_pembayaran ?? ($totalDenda > 0 ? 'Tunai' : 'Tanpa Denda');
                        $kondisi = $item->keterangan ?? 'Baik & Lengkap';
                    @endphp
                    <tr class="baris-kembali" style="border-bottom: 1px solid #F3EFE8;">
                        <td class="ps-4 text-muted" style="font-size: 0.86rem;">{{ $index + 1 }}</td>
                        <td class="fw-bold" style="font-size: 0.86rem; color: #4A3516;">{{ $kode }}</td>
                        <td class="fw-medium" style="font-size: 0.85rem; color: #1F1915;">{{ $namaPenyewa }}</td>
                        <td style="font-size: 0.85rem;">{{ $tglAktualFmt }}</td>
                        <td>
                            @if($hariTelat > 0)
                                <span class="badge rounded-pill" style="background-color: #FEE2E2; color: #991B1B; font-weight: 600; font-size: 0.75rem; padding: 0.35rem 0.75rem;">
                                    Terlambat {{ $hariTelat }} hari
                                </span>
                            @else
                                <span class="badge rounded-pill" style="background-color: #DCFCE7; color: #166534; font-weight: 600; font-size: 0.75rem; padding: 0.35rem 0.75rem;">
                                    Tepat Waktu
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold" style="font-size: 0.88rem; color: #1F1915;">
                                Rp {{ number_format($totalDenda, 0, ',', '.') }}
                            </div>
                            <span class="badge mt-1" style="background-color: #F4EFE6; color: #4A3516; border: 1px solid #E2DBD0; font-size: 0.7rem; font-weight: 600;">
                                {{ $metodeBayar }}
                            </span>
                        </td>
                        <td style="font-size: 0.85rem;">{{ $kondisi }}</td>
                        <td class="pe-4 text-end text-nowrap">
                            <a href="{{ route('pengembalian.cetak', $idKembali) }}" target="_blank" class="btn btn-sm me-1"
                                title="Cetak Bukti PDF"
                                style="background-color: #FFFFFF; color: #4A3516; border: 1px solid #D9D0C0; font-weight: 600; border-radius: 8px; font-size: 0.8rem;">
                                <i class="bi bi-printer me-1"></i>PDF
                            </a>
                            <form action="{{ url('/pengembalian/' . $idKembali) }}" method="POST" class="d-inline form-hapus-kembali" data-kode="{{ $kode }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-kembali" style="border-radius: 8px; font-size: 0.8rem;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="fw-bold mb-1" style="color: #1F1915; font-size: 0.95rem;">Belum ada riwayat pengembalian</div>
                            <div class="text-muted mb-3" style="font-size: 0.83rem;">Proses pengembalian perlengkapan dari transaksi yang sedang disewa.</div>
                            <button type="button" class="btn text-white fw-semibold"
                                style="background-color: #4A3516; border-radius: 9px; font-size: 0.84rem; padding: 0.5rem 1.1rem;"
                                data-bs-toggle="modal" data-bs-target="#modalTambahPengembalian">
                                Proses Pengembalian
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Proses Pengembalian -->
<div class="modal fade" id="modalTambahPengembalian" data-auto-open="{{ $selectedSewaId ? '1' : '0' }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 p-2">
            <form action="{{ url('/pengembalian') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-1">
                    <h5 class="modal-title fw-bold" style="color: #1F1915;">Proses Pengembalian Perlengkapan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small">Pilih Transaksi yang Sedang Disewa</label>
                            <select name="penyewaan_id" id="selectTransaksiSewa" class="form-select" style="border-color: #E2DBD0; border-radius: 9px;" required>
                                <option value="" data-rencana="">-- Pilih Transaksi Aktif --</option>
                                @foreach($penyewaanAktif ?? [] as $aktif)
                                    @php
                                        $idAktif = $aktif->id_penyewaan ?? $aktif->id;
                                        $kodeAktif = $aktif->kode_transaksi ?? ('TRX-' . str_pad($idAktif, 4, '0', STR_PAD_LEFT));
                                        $namaAktif = $aktif->penyewa->nama_lengkap ?? '-';
                                        $rencanaRaw = $aktif->tanggal_rencana_kembali ?? $aktif->tanggal_kembali_rencana ?? $aktif->tanggal_kembali;
                                        $rencanaYmd = $rencanaRaw ? \Carbon\Carbon::parse($rencanaRaw)->format('Y-m-d') : '';
                                    @endphp
                                    <option value="{{ $idAktif }}" data-rencana="{{ $rencanaYmd }}" {{ (string)$selectedSewaId === (string)$idAktif ? 'selected' : '' }}>
                                        {{ $kodeAktif }} — {{ $namaAktif }} (Rencana kembali: {{ $rencanaRaw ? \Carbon\Carbon::parse($rencanaRaw)->format('d/m/Y') : '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tanggal Kembali Aktual</label>
                            <input type="date" name="tanggal_aktual_kembali" id="tglAktual" class="form-control" style="border-color: #E2DBD0; border-radius: 9px;" value="{{ old('tanggal_aktual_kembali', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Denda Kerusakan (Rp)</label>
                            <input type="number" name="denda_kerusakan" id="dendaKerusakan" class="form-control" style="border-color: #E2DBD0; border-radius: 9px;" value="0" min="0" step="1000">
                        </div>

                        <!-- Metode Pembayaran Denda (Muncul saat Total Denda > 0) -->
                        <div class="col-md-6" id="wrapMetodeDenda" style="display: none;">
                            <label class="form-label fw-semibold small">Metode Pembayaran Denda</label>
                            <select name="metode_pembayaran" id="selectMetodeDenda" class="form-select" style="border-color: #E2DBD0; border-radius: 9px;">
                                <option value="Tunai">Tunai / Cash di Kasir</option>
                                <option value="QRIS">QRIS (All Payment)</option>
                                <optgroup label="Transfer Bank">
                                    <option value="Transfer BRI">Transfer Bank BRI</option>
                                    <option value="Transfer BCA">Transfer Bank BCA</option>
                                    <option value="Transfer BNI">Transfer Bank BNI</option>
                                </optgroup>
                                <optgroup label="Dompet Digital (E-Wallet)">
                                    <option value="DANA">DANA</option>
                                    <option value="OVO">OVO</option>
                                    <option value="GoPay">GoPay</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-6" id="wrapInfoDenda" style="display: none;">
                            <label class="form-label fw-semibold small">Info Tujuan Pembayaran Denda</label>
                            <div id="infoTujuanDenda" class="px-3 py-2 rounded-3 small fw-medium" style="background-color: #FAF7F2; border: 1px solid #E2DBD0; color: #4A3516; min-height: 38px; display: flex; align-items: center;">
                                Pembayaran denda tunai langsung diterima kasir.
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Catatan Kondisi Alat</label>
                            <input type="text" name="keterangan" class="form-control" style="border-color: #E2DBD0; border-radius: 9px;" placeholder="Contoh: Lengkap dan bersih / Pasak tenda kurang 1">
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background-color: #F8F5F0; border: 1px solid #EAE3D9;">
                                <div>
                                    <div class="small text-muted" id="infoTelat">Estimasi Total Denda (Tarif keterlambatan Rp 25.000/hari)</div>
                                    <div class="fs-4 fw-bold" style="color: #4A3516;" id="teksTotalDenda">Rp 0</div>
                                </div>
                                <span class="badge" style="background-color: #EFE8DA; color: #4A3516; font-size: 0.78rem; padding: 0.45rem 0.8rem;" id="badgeDendaPreview">
                                    Tanpa Denda
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-1">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #4A3516; border-radius: 9px;">Selesaikan Pengembalian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Konfirmasi Hapus Riwayat Pengembalian dengan SweetAlert2
    document.querySelectorAll('.btn-hapus-kembali').forEach(btn => {
        btn.addEventListener('click', function () {
            const form = this.closest('.form-hapus-kembali');
            const kode = form.getAttribute('data-kode');

            Swal.fire({
                title: 'Hapus Riwayat Pengembalian?',
                text: `Riwayat pengembalian ${kode} akan dihapus dan status penyewaan kembali menjadi Sedang Disewa.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // 2. Pencarian Tabel
    const searchInput = document.getElementById('searchPengembalian');
    const rows = document.querySelectorAll('.baris-kembali');
    const jumlahSpan = document.getElementById('jumlahTampilKembali');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            let tampil = 0;
            rows.forEach(row => {
                const cocok = row.textContent.toLowerCase().includes(keyword);
                row.style.display = cocok ? '' : 'none';
                if (cocok) tampil++;
            });
            if (jumlahSpan) jumlahSpan.textContent = tampil;
        });
    }

    // 3. Info Dinamis Metode Pembayaran Denda
    const selectMetodeDenda = document.getElementById('selectMetodeDenda');
    const infoTujuanDenda = document.getElementById('infoTujuanDenda');
    const badgeDendaPreview = document.getElementById('badgeDendaPreview');
    const wrapMetodeDenda = document.getElementById('wrapMetodeDenda');
    const wrapInfoDenda = document.getElementById('wrapInfoDenda');

    const detailRekeningDenda = {
        'Tunai': 'Pembayaran denda tunai langsung diterima kasir.',
        'QRIS': 'Scan QRIS Resmi MyCamp Rental (NMID: ID102030405060).',
        'Transfer BRI': 'No. Rek BRI: 0021-01-009876-50-2 a.n. MyCamp Outdoor',
        'Transfer BCA': 'No. Rek BCA: 8210-456-789 a.n. MyCamp Outdoor',
        'Transfer BNI': 'No. Rek BNI: 0987-654-321 a.n. MyCamp Outdoor',
        'DANA': 'Nomor DANA Kasir: 0812-3456-7890 a.n. MyCamp Rental',
        'OVO': 'Nomor OVO Kasir: 0812-3456-7890 a.n. MyCamp Rental',
        'GoPay': 'Nomor GoPay Kasir: 0812-3456-7890 a.n. MyCamp Rental'
    };

    if (selectMetodeDenda) {
        selectMetodeDenda.addEventListener('change', function () {
            const val = this.value;
            infoTujuanDenda.textContent = detailRekeningDenda[val] || '';
            badgeDendaPreview.textContent = val;
        });
    }

    // 4. Kalkulator Otomatis Denda
    const selectTrx = document.getElementById('selectTransaksiSewa');
    const tglAktual = document.getElementById('tglAktual');
    const dendaRusak = document.getElementById('dendaKerusakan');
    const infoTelat = document.getElementById('infoTelat');
    const teksTotalDenda = document.getElementById('teksTotalDenda');

    function hitungDenda() {
        const selected = selectTrx.options[selectTrx.selectedIndex];
        const rencanaStr = selected ? selected.getAttribute('data-rencana') : '';
        const aktualStr = tglAktual.value;
        const rusak = Math.max(0, parseFloat(dendaRusak.value) || 0);

        let hariTelat = 0;
        if (rencanaStr && aktualStr) {
            const dRencana = new Date(rencanaStr);
            const dAktual = new Date(aktualStr);
            const diff = Math.round((dAktual - dRencana) / (1000 * 60 * 60 * 24));
            hariTelat = Math.max(0, diff);
        }

        const dendaTelat = hariTelat * 25000;
        const total = dendaTelat + rusak;

        infoTelat.textContent = hariTelat > 0
            ? 'Terlambat ' + hariTelat + ' hari (Denda telat Rp ' + dendaTelat.toLocaleString('id-ID') + ')'
            : 'Tepat waktu (0 hari keterlambatan)';
        teksTotalDenda.textContent = 'Rp ' + total.toLocaleString('id-ID');

        if (total > 0) {
            wrapMetodeDenda.style.display = 'block';
            wrapInfoDenda.style.display = 'block';
            badgeDendaPreview.textContent = selectMetodeDenda.value;
        } else {
            wrapMetodeDenda.style.display = 'none';
            wrapInfoDenda.style.display = 'none';
            badgeDendaPreview.textContent = 'Tanpa Denda';
        }
    }

    [selectTrx, tglAktual, dendaRusak].forEach(el => {
        if (el) {
            el.addEventListener('change', hitungDenda);
            el.addEventListener('input', hitungDenda);
        }
    });

    const modalEl = document.getElementById('modalTambahPengembalian');
    if (modalEl) {
        modalEl.addEventListener('shown.bs.modal', hitungDenda);
        if (modalEl.getAttribute('data-auto-open') === '1') {
            const modalObj = new bootstrap.Modal(modalEl);
            modalObj.show();
        }
    }
});
</script>
@endpush