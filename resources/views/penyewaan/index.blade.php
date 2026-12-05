@extends('layouts.app')

@section('title', 'Transaksi Sewa – MyCamp')
@section('breadcrumb', 'Transaksi Sewa')

@section('content')
@php
    $dataSewa = $penyewaanList ?? $penyewaan ?? collect();
    $jumlahData = $dataSewa->count();
@endphp

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 1.5rem; color: #1F1915; letter-spacing: -0.02em;">
            Transaksi Sewa
        </h1>
        <p class="mb-0" style="font-size: 0.88rem; color: #7A7267;">
            Catat penyewaan perlengkapan camping, metode pembayaran, dan cetak nota transaksi PDF.
        </p>
    </div>

    <button type="button" class="btn d-inline-flex align-items-center gap-2 text-white fw-semibold"
        style="background-color: #4A3516; border-radius: 10px; padding: 0.6rem 1.15rem; font-size: 0.88rem;"
        data-bs-toggle="modal" data-bs-target="#modalTambahSewa">
        <i class="bi bi-plus-lg"></i>
        <span>Buat Transaksi</span>
    </button>
</div>

<!-- Kartu Utama Tabel -->
<div class="bg-white" style="border: 1px solid #EAE3D9; border-radius: 14px; overflow: hidden;">
    <!-- Toolbar Pencarian & Filter -->
    <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 460px;">
            <div class="position-relative flex-grow-1">
                <i class="bi bi-search position-absolute" style="left: 13px; top: 50%; transform: translateY(-50%); color: #9A9287; font-size: 0.85rem;"></i>
                <input type="text" id="searchTransaksi" class="form-control"
                    placeholder="Cari kode transaksi, nama penyewa, atau alat..."
                    style="padding-left: 2.2rem; border-color: #E2DBD0; border-radius: 9px; font-size: 0.86rem;">
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span style="font-size: 0.83rem; color: #7A7267;">
                <strong id="jumlahTampilSewa" style="color: #1F1915;">{{ $jumlahData }}</strong> transaksi
            </span>

            <div class="btn-group p-1" style="background-color: #F6F2EB; border-radius: 9px; border: 1px solid #EAE3D9;">
                <button type="button" class="btn btn-sm filter-status-btn active" data-filter="semua"
                    style="background-color: #FFFFFF; color: #1F1915; font-weight: 600; font-size: 0.78rem; border-radius: 7px; padding: 0.25rem 0.7rem;">
                    Semua
                </button>
                <button type="button" class="btn btn-sm filter-status-btn" data-filter="disewa"
                    style="color: #7A7267; font-weight: 500; font-size: 0.78rem; border-radius: 7px; padding: 0.25rem 0.7rem;">
                    Disewa
                </button>
                <button type="button" class="btn btn-sm filter-status-btn" data-filter="selesai"
                    style="color: #7A7267; font-weight: 500; font-size: 0.78rem; border-radius: 7px; padding: 0.25rem 0.7rem;">
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle" id="tabelPenyewaan">
            <thead>
                <tr style="background-color: #FBF9F5; border-top: 1px solid #EAE3D9; border-bottom: 1px solid #EAE3D9;">
                    <th class="ps-4 py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em; width: 60px;">NO</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">KODE & PENYEWA</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">PERLENGKAPAN</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">DURASI SEWA</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">TOTAL & BAYAR</th>
                    <th class="py-3" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">STATUS</th>
                    <th class="pe-4 py-3 text-end" style="font-size: 0.72rem; font-weight: 700; color: #7A7267; letter-spacing: 0.05em;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataSewa as $index => $item)
                    @php
                        $idTrx = $item->id_penyewaan ?? $item->id;
                        $kode = $item->kode_transaksi ?? ('TRX-' . str_pad($idTrx, 4, '0', STR_PAD_LEFT));
                        $namaPenyewa = $item->penyewa->nama_lengkap ?? '-';
                        $telpPenyewa = $item->penyewa->telepon ?? $item->penyewa->no_telepon ?? '';
                        $tglSewa = $item->tanggal_sewa ? \Carbon\Carbon::parse($item->tanggal_sewa)->format('d M Y') : '-';
                        $tglKembaliRaw = $item->tanggal_rencana_kembali ?? $item->tanggal_kembali_rencana ?? $item->tanggal_kembali;
                        $tglKembali = $tglKembaliRaw ? \Carbon\Carbon::parse($tglKembaliRaw)->format('d M Y') : '-';
                        $totalBiaya = $item->total_biaya ?? 0;
                        $metodeBayar = $item->metode_pembayaran ?? 'Tunai';
                        $statusRaw = strtolower($item->status ?? 'disewa');
                        $isAktif = !in_array($statusRaw, ['selesai', 'dikembalikan']);
                        $statusKey = $isAktif ? 'disewa' : 'selesai';
                    @endphp
                    <tr class="baris-sewa" data-status="{{ $statusKey }}" style="border-bottom: 1px solid #F3EFE8;">
                        <td class="ps-4 text-muted" style="font-size: 0.86rem;">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold" style="font-size: 0.86rem; color: #4A3516;">{{ $kode }}</div>
                            <div class="fw-medium" style="font-size: 0.85rem; color: #1F1915;">{{ $namaPenyewa }}</div>
                            @if($telpPenyewa)
                                <div class="text-muted" style="font-size: 0.76rem;">{{ $telpPenyewa }}</div>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem;">
                            @foreach($item->details as $det)
                                <div>
                                    {{ $det->peralatan->nama_alat ?? 'Perlengkapan' }}
                                    <span class="badge bg-light text-dark border ms-1">{{ $det->jumlah ?? 1 }}x</span>
                                </div>
                            @endforeach
                        </td>
                        <td style="font-size: 0.83rem;">
                            <div>{{ $tglSewa }} <span class="text-muted">s/d</span></div>
                            <div class="fw-semibold" style="color: #1F1915;">{{ $tglKembali }}</div>
                        </td>
                        <td>
                            <div class="fw-bold" style="font-size: 0.88rem; color: #1F1915;">
                                Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                            </div>
                            <span class="badge mt-1" style="background-color: #F4EFE6; color: #4A3516; border: 1px solid #E2DBD0; font-size: 0.7rem; font-weight: 600;">
                                {{ $metodeBayar }}
                            </span>
                        </td>
                        <td>
                            @if($isAktif)
                                <span class="badge rounded-pill" style="background-color: #FEF3C7; color: #92400E; font-weight: 600; font-size: 0.75rem; padding: 0.35rem 0.75rem;">
                                    Sedang Disewa
                                </span>
                            @else
                                <span class="badge rounded-pill" style="background-color: #DCFCE7; color: #166534; font-weight: 600; font-size: 0.75rem; padding: 0.35rem 0.75rem;">
                                    Selesai
                                </span>
                            @endif
                        </td>
                        <td class="pe-4 text-end text-nowrap">
                            <a href="{{ route('penyewaan.cetak', $idTrx) }}" target="_blank" class="btn btn-sm me-1"
                                title="Cetak Nota PDF"
                                style="background-color: #FFFFFF; color: #4A3516; border: 1px solid #D9D0C0; font-weight: 600; border-radius: 8px; font-size: 0.8rem;">
                                <i class="bi bi-printer me-1"></i>PDF
                            </a>
                            @if($isAktif)
                                <a href="{{ url('/pengembalian?penyewaan_id=' . $idTrx) }}" class="btn btn-sm me-1"
                                    style="background-color: #F4EFE6; color: #4A3516; font-weight: 600; border-radius: 8px; font-size: 0.8rem;">
                                    Kembalikan
                                </a>
                            @endif
                            <form action="{{ url('/penyewaan/' . $idTrx) }}" method="POST" class="d-inline form-hapus-sewa" data-kode="{{ $kode }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-sewa" style="border-radius: 8px; font-size: 0.8rem;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="fw-bold mb-1" style="color: #1F1915; font-size: 0.95rem;">Belum ada data transaksi sewa</div>
                            <div class="text-muted mb-3" style="font-size: 0.83rem;">Buat transaksi pertama untuk mulai mencatat penyewaan perlengkapan.</div>
                            <button type="button" class="btn text-white fw-semibold"
                                style="background-color: #4A3516; border-radius: 9px; font-size: 0.84rem; padding: 0.5rem 1.1rem;"
                                data-bs-toggle="modal" data-bs-target="#modalTambahSewa">
                                Buat Transaksi
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Buat Transaksi Baru -->
<div class="modal fade" id="modalTambahSewa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 p-2">
            <form action="{{ url('/penyewaan') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-1">
                    <h5 class="modal-title fw-bold" style="color: #1F1915;">Buat Transaksi Penyewaan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Pilih Pelanggan Penyewa</label>
                            <select name="penyewa_id" class="form-select" style="border-color: #E2DBD0; border-radius: 9px;" required>
                                <option value="">-- Pilih Penyewa --</option>
                                @foreach($penyewaList ?? [] as $p)
                                    <option value="{{ $p->id_penyewa }}" {{ old('penyewa_id') == $p->id_penyewa ? 'selected' : '' }}>
                                        {{ $p->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Tanggal Sewa</label>
                            <input type="date" name="tanggal_sewa" id="tglSewa" class="form-control" style="border-color: #E2DBD0; border-radius: 9px;" value="{{ old('tanggal_sewa', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Rencana Kembali</label>
                            <input type="date" name="tanggal_rencana_kembali" id="tglKembali" class="form-control" style="border-color: #E2DBD0; border-radius: 9px;" value="{{ old('tanggal_rencana_kembali', date('Y-m-d', strtotime('+1 day'))) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Pilih Perlengkapan Camping</label>
                            <select name="peralatan_id" id="selectAlat" class="form-select" style="border-color: #E2DBD0; border-radius: 9px;" required>
                                <option value="" data-harga="0" data-stok="99">-- Pilih Alat --</option>
                                @foreach($peralatanList ?? [] as $alat)
                                    @php
                                        $harga = $alat->harga_sewa_per_hari ?? 0;
                                    @endphp
                                    <option value="{{ $alat->id_peralatan }}" data-harga="{{ $harga }}" data-stok="{{ $alat->stok_tersedia }}" {{ old('peralatan_id') == $alat->id_peralatan ? 'selected' : '' }}>
                                        {{ $alat->nama_alat }} — Rp {{ number_format($harga, 0, ',', '.') }}/hari (Stok: {{ $alat->stok_tersedia }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jumlah Unit</label>
                            <input type="number" name="jumlah" id="inputJumlah" class="form-control" style="border-color: #E2DBD0; border-radius: 9px;" value="{{ old('jumlah', 1) }}" min="1" required>
                        </div>

                        <!-- Pilihan Metode Pembayaran -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="selectMetodeBayar" class="form-select" style="border-color: #E2DBD0; border-radius: 9px;" required>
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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Info Tujuan Pembayaran</label>
                            <div id="infoTujuanBayar" class="px-3 py-2 rounded-3 small fw-medium" style="background-color: #FAF7F2; border: 1px solid #E2DBD0; color: #4A3516; min-height: 38px; display: flex; align-items: center;">
                                Pembayaran tunai langsung diterima oleh petugas kasir.
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background-color: #F8F5F0; border: 1px solid #EAE3D9;">
                                <div>
                                    <div class="small text-muted" id="labelDurasi">Estimasi Total Biaya Sewa (1 Hari)</div>
                                    <div class="fs-4 fw-bold" style="color: #4A3516;" id="teksTotalBiaya">Rp 0</div>
                                </div>
                                <span class="badge" style="background-color: #EFE8DA; color: #4A3516; font-size: 0.78rem; padding: 0.45rem 0.8rem;" id="badgeMetodePreview">
                                    Tunai
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-1">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #4A3516; border-radius: 9px;">Simpan & Proses Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Konfirmasi Hapus Transaksi dengan SweetAlert2
    document.querySelectorAll('.btn-hapus-sewa').forEach(btn => {
        btn.addEventListener('click', function () {
            const form = this.closest('.form-hapus-sewa');
            const kode = form.getAttribute('data-kode');

            Swal.fire({
                title: 'Hapus Transaksi?',
                text: `Transaksi ${kode} akan dihapus dan stok perlengkapan akan dipulihkan otomatis.`,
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

    // 2. Info Dinamis Metode Pembayaran
    const selectMetode = document.getElementById('selectMetodeBayar');
    const infoTujuan = document.getElementById('infoTujuanBayar');
    const badgePreview = document.getElementById('badgeMetodePreview');
    const detailRekening = {
        'Tunai': 'Pembayaran tunai langsung diterima oleh petugas kasir.',
        'QRIS': 'Scan QRIS Resmi MyCamp Rental (NMID: ID102030405060).',
        'Transfer BRI': 'No. Rek BRI: 0021-01-009876-50-2 a.n. MyCamp Outdoor',
        'Transfer BCA': 'No. Rek BCA: 8210-456-789 a.n. MyCamp Outdoor',
        'Transfer BNI': 'No. Rek BNI: 0987-654-321 a.n. MyCamp Outdoor',
        'DANA': 'Nomor DANA Kasir: 0812-3456-7890 a.n. MyCamp Rental',
        'OVO': 'Nomor OVO Kasir: 0812-3456-7890 a.n. MyCamp Rental',
        'GoPay': 'Nomor GoPay Kasir: 0812-3456-7890 a.n. MyCamp Rental'
    };

    if (selectMetode) {
        selectMetode.addEventListener('change', function () {
            const val = this.value;
            infoTujuan.textContent = detailRekening[val] || '';
            badgePreview.textContent = val;
        });
    }

    // 3. Pencarian & Filter Status Tabel
    const searchInput = document.getElementById('searchTransaksi');
    const rows = document.querySelectorAll('.baris-sewa');
    const jumlahSpan = document.getElementById('jumlahTampilSewa');
    const filterBtns = document.querySelectorAll('.filter-status-btn');
    let activeStatus = 'semua';

    function filterTabel() {
        const keyword = searchInput ? searchInput.value.toLowerCase() : '';
        let tampil = 0;

        rows.forEach(row => {
            const matchText = row.textContent.toLowerCase().includes(keyword);
            const matchStatus = activeStatus === 'semua' || row.getAttribute('data-status') === activeStatus;
            const visible = matchText && matchStatus;
            row.style.display = visible ? '' : 'none';
            if (visible) tampil++;
        });

        if (jumlahSpan) jumlahSpan.textContent = tampil;
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterTabel);
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => {
                b.style.backgroundColor = 'transparent';
                b.style.color = '#7A7267';
                b.style.fontWeight = '500';
            });
            this.style.backgroundColor = '#FFFFFF';
            this.style.color = '#1F1915';
            this.style.fontWeight = '600';
            activeStatus = this.getAttribute('data-filter');
            filterTabel();
        });
    });

    // 4. Kalkulator Estimasi Biaya Sewa
    const selectAlat = document.getElementById('selectAlat');
    const inputJumlah = document.getElementById('inputJumlah');
    const tglSewa = document.getElementById('tglSewa');
    const tglKembali = document.getElementById('tglKembali');
    const labelDurasi = document.getElementById('labelDurasi');
    const teksTotalBiaya = document.getElementById('teksTotalBiaya');

    function hitungTotalSewa() {
        const selected = selectAlat.options[selectAlat.selectedIndex];
        const harga = parseFloat(selected ? selected.getAttribute('data-harga') : 0) || 0;
        const stokMax = parseInt(selected ? selected.getAttribute('data-stok') : 99) || 99;
        inputJumlah.max = stokMax;

        const jumlah = Math.max(1, parseInt(inputJumlah.value) || 1);

        let hari = 1;
        if (tglSewa.value && tglKembali.value) {
            const d1 = new Date(tglSewa.value);
            const d2 = new Date(tglKembali.value);
            const selisih = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
            hari = Math.max(1, selisih);
        }

        const total = harga * jumlah * hari;
        labelDurasi.textContent = 'Estimasi Total Biaya Sewa (' + hari + ' Hari)';
        teksTotalBiaya.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    [selectAlat, inputJumlah, tglSewa, tglKembali].forEach(el => {
        if (el) {
            el.addEventListener('change', hitungTotalSewa);
            el.addEventListener('input', hitungTotalSewa);
        }
    });

    const modalEl = document.getElementById('modalTambahSewa');
    if (modalEl) {
        modalEl.addEventListener('shown.bs.modal', hitungTotalSewa);
    }
});
</script>
@endpush