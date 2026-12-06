@extends('layouts.app')

@section('title', 'Dashboard & Laporan')

@section('content')
@php
    $daftarBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
@endphp

<div class="space-y-6">
    {{-- Header & Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-[#1f1b16]">Dashboard & Laporan Rental</h1>
            <p class="text-[13px] text-[#6e655c]">Ringkasan performa penyewaan peralatan outdoor & evaluasi target bulanan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 print:hidden">
            <form id="filterForm" action="{{ route('laporan.index') }}" method="GET" class="flex items-center gap-2">
                <select name="bulan" id="filterBulan" class="text-[13px] bg-[#fffdf9] border border-[#dfd6c5] rounded-lg px-3 py-2 text-[#1f1b16] focus:outline-none focus:border-[#4a3519]">
                    <option value="">Semua Bulan</option>
                    @foreach($daftarBulan as $num => $nama)
                        <option value="{{ $num }}" {{ (string)$bulan === (string)$num ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>

                <select name="tahun" id="filterTahun" class="text-[13px] bg-[#fffdf9] border border-[#dfd6c5] rounded-lg px-3 py-2 text-[#1f1b16] focus:outline-none focus:border-[#4a3519]">
                    @for($y = date('Y') + 1; $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>

            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-1.5 text-[13px] font-medium bg-[#fffdf9] border border-[#dfd6c5] text-[#4a3519] hover:bg-[#efe8da] px-3.5 py-2 rounded-lg transition cursor-pointer">
                Cetak Laporan
            </button>

            <button type="button" id="btnBukaModalTambah"
                class="inline-flex items-center gap-1.5 text-[13px] font-semibold bg-[#4a3519] text-white hover:bg-[#382812] px-4 py-2 rounded-lg transition cursor-pointer">
                + Target Bulanan
            </button>
        </div>
    </div>

    {{-- Alert Sukses & Error Validasi --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-[13px] px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 text-[13px] px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 4 Kartu KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl p-4">
            <p class="text-[12px] font-medium text-[#6e655c]">Total Pendapatan ({{ $bulan ? $daftarBulan[(int)$bulan] : 'Tahun' }} {{ $tahun }})</p>
            <p class="text-xl font-bold text-[#4a3519] mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            <p class="text-[11px] text-[#6e655c] mt-1">Sewa: Rp {{ number_format($totalPendapatanSewa, 0, ',', '.') }} | Denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
        </div>

        <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl p-4">
            <p class="text-[12px] font-medium text-[#6e655c]">Total Transaksi ({{ $tahun }})</p>
            <p class="text-xl font-bold text-[#1f1b16] mt-1">{{ $totalTransaksi }} <span class="text-[13px] font-normal text-[#6e655c]">transaksi</span></p>
            <p class="text-[11px] text-[#6e655c] mt-1">Akumulasi penyewaan tercatat</p>
        </div>

        <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl p-4">
            <p class="text-[12px] font-medium text-[#6e655c]">Katalog Peralatan</p>
            <p class="text-xl font-bold text-[#1f1b16] mt-1">{{ $totalPeralatan }} <span class="text-[13px] font-normal text-[#6e655c]">item</span></p>
            <p class="text-[11px] text-[#6e655c] mt-1">Total unit peralatan terdaftar</p>
        </div>

        <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl p-4">
            <p class="text-[12px] font-medium text-[#6e655c]">Penyewa Terdaftar</p>
            <p class="text-xl font-bold text-[#1f1b16] mt-1">{{ $totalPenyewa }} <span class="text-[13px] font-normal text-[#6e655c]">orang</span></p>
            <p class="text-[11px] text-[#6e655c] mt-1">Pelanggan terverifikasi</p>
        </div>
    </div>

    {{-- Bagian Grafik (Chart.js) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Grafik Pendapatan Bulanan vs Target --}}
        <div class="lg:col-span-2 bg-[#fffdf9] border border-[#dfd6c5] rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-[15px] font-bold text-[#1f1b16]">Pendapatan Rental vs Target Bulanan ({{ $tahun }})</h2>
                    <p class="text-[12px] text-[#6e655c]">Perbandingan realisasi omzet sewa + denda terhadap target bulanan</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="chartPendapatan"></canvas>
            </div>
        </div>

        {{-- Grafik Peralatan Paling Sering Disewa --}}
        <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl p-5">
            <div class="mb-4">
                <h2 class="text-[15px] font-bold text-[#1f1b16]">Alat Paling Sering Disewa</h2>
                <p class="text-[12px] text-[#6e655c]">Top 5 peralatan outdoor terpopuler</p>
            </div>
            <div class="h-64">
                <canvas id="chartTopAlat"></canvas>
            </div>
        </div>
    </div>

    {{-- Tabel CRUD Target & Evaluasi Laporan Bulanan --}}
    <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#dfd6c5] flex items-center justify-between">
            <div>
                <h2 class="text-[15px] font-bold text-[#1f1b16]">Target & Evaluasi Pendapatan Bulanan ({{ $tahun }})</h2>
                <p class="text-[12px] text-[#6e655c]">Kelola target omzet bulanan dan catatan evaluasi operasional</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-[#efe8da] text-[#4a3519] border-b border-[#dfd6c5]">
                        <th class="py-3 px-4 font-semibold">Bulan</th>
                        <th class="py-3 px-4 font-semibold">Target Pendapatan</th>
                        <th class="py-3 px-4 font-semibold">Realisasi</th>
                        <th class="py-3 px-4 font-semibold">Pencapaian</th>
                        <th class="py-3 px-4 font-semibold">Catatan Evaluasi</th>
                        <th class="py-3 px-4 font-semibold text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfd6c5]">
                    @forelse($targets as $item)
                        @php
                            $realisasi = $pendapatanBulanan[$item->bulan - 1] ?? 0;
                            $persen = $item->target_pendapatan > 0 ? round(($realisasi / $item->target_pendapatan) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-[#f6f2ea]/60">
                            <td class="py-3 px-4 font-medium">{{ $daftarBulan[$item->bulan] }} {{ $item->tahun }}</td>
                            <td class="py-3 px-4">Rp {{ number_format($item->target_pendapatan, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 font-semibold text-[#4a3519]">Rp {{ number_format($realisasi, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $persen >= 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $persen }}%
                                </span>
                            </td>
                            <td class="py-3 px-4 text-[#6e655c]">{{ $item->catatan_evaluasi ?: '-' }}</td>
                            <td class="py-3 px-4 text-right space-x-2 print:hidden">
                                <button type="button"
                                    class="btn-edit text-xs font-medium text-[#4a3519] hover:underline cursor-pointer"
                                    data-id="{{ $item->id }}"
                                    data-bulan="{{ $daftarBulan[$item->bulan] }} {{ $item->tahun }}"
                                    data-target="{{ (int)$item->target_pendapatan }}"
                                    data-catatan="{{ $item->catatan_evaluasi }}">
                                    Edit
                                </button>
                                <form action="{{ route('laporan.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus target bulan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#6e655c]">Belum ada data target pendapatan untuk tahun {{ $tahun }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Target (Create) --}}
<div id="modalTambah" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4 print:hidden">
    <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl max-w-md w-full p-5 shadow-lg">
        <h3 class="text-base font-bold text-[#1f1b16] mb-3">Tambah Target Pendapatan Bulanan</h3>
        <form action="{{ route('laporan.store') }}" method="POST" class="space-y-3 text-[13px]">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-medium mb-1">Bulan</label>
                    <select name="bulan" required class="w-full border border-[#dfd6c5] rounded-lg px-3 py-2 bg-white">
                        @foreach($daftarBulan as $num => $nama)
                            <option value="{{ $num }}" {{ $num == date('n') ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ $tahun }}" required class="w-full border border-[#dfd6c5] rounded-lg px-3 py-2 bg-white">
                </div>
            </div>
            <div>
                <label class="block font-medium mb-1">Target Pendapatan (Rp)</label>
                <input type="number" name="target_pendapatan" min="0" step="1000" placeholder="Contoh: 5000000" required class="w-full border border-[#dfd6c5] rounded-lg px-3 py-2 bg-white">
            </div>
            <div>
                <label class="block font-medium mb-1">Catatan Evaluasi / Strategi</label>
                <input type="text" name="catatan_evaluasi" placeholder="Opsional..." class="w-full border border-[#dfd6c5] rounded-lg px-3 py-2 bg-white">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btnTutupModal px-3.5 py-2 rounded-lg border border-[#dfd6c5] text-[#6e655c] cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#4a3519] text-white font-semibold cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Target (Update) --}}
<div id="modalEdit" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4 print:hidden">
    <div class="bg-[#fffdf9] border border-[#dfd6c5] rounded-xl max-w-md w-full p-5 shadow-lg">
        <h3 class="text-base font-bold text-[#1f1b16] mb-1">Edit Target Bulanan</h3>
        <p id="editJudulBulan" class="text-xs text-[#6e655c] mb-3"></p>
        <form id="formEditTarget" method="POST" class="space-y-3 text-[13px]">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium mb-1">Target Pendapatan (Rp)</label>
                <input type="number" name="target_pendapatan" id="editTargetNominal" min="0" step="1000" required class="w-full border border-[#dfd6c5] rounded-lg px-3 py-2 bg-white">
            </div>
            <div>
                <label class="block font-medium mb-1">Catatan Evaluasi</label>
                <input type="text" name="catatan_evaluasi" id="editCatatan" class="w-full border border-[#dfd6c5] rounded-lg px-3 py-2 bg-white">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btnTutupModal px-3.5 py-2 rounded-lg border border-[#dfd6c5] text-[#6e655c] cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#4a3519] text-white font-semibold cursor-pointer">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Filter otomatis saat bulan atau tahun diganti (jQuery)
    $('#filterBulan, #filterTahun').on('change', function() {
        $('#filterForm').submit();
    });

    // Kontrol Modal Tambah
    $('#btnBukaModalTambah').on('click', function() {
        $('#modalTambah').removeClass('hidden').addClass('flex');
    });

    // Kontrol Modal Edit (isi data dinamis via jQuery)
    $('.btn-edit').on('click', function() {
        const id = $(this).data('id');
        $('#editJudulBulan').text('Periode: ' + $(this).data('bulan'));
        $('#editTargetNominal').val($(this).data('target'));
        $('#editCatatan').val($(this).data('catatan'));
        $('#formEditTarget').attr('action', '/laporan/' + id);
        $('#modalEdit').removeClass('hidden').addClass('flex');
    });

    $('.btnTutupModal').on('click', function() {
        $('#modalTambah, #modalEdit').removeClass('flex').addClass('hidden');
    });

    // Grafik 1: Pendapatan vs Target Bulanan
    new Chart(document.getElementById('chartPendapatan'), {
        type: 'bar',
        data: {
            labels: @json($namaBulan),
            datasets: [
                {
                    label: 'Pendapatan Aktual (Rp)',
                    data: @json($pendapatanBulanan),
                    backgroundColor: '#4a3519',
                    borderRadius: 6
                },
                {
                    label: 'Target Pendapatan (Rp)',
                    data: @json($targetBulanan),
                    backgroundColor: '#d4c5ae',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });

    // Grafik 2: Peralatan Paling Sering Disewa
    new Chart(document.getElementById('chartTopAlat'), {
        type: 'doughnut',
        data: {
            labels: @json($topAlatLabels),
            datasets: [{
                data: @json($topAlatData),
                backgroundColor: ['#4a3519', '#7c5c34', '#a88456', '#cbb292', '#e5d8c5'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endpush
