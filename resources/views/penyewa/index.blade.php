@extends('layouts.app')

@section('title', 'Data Penyewa')

@section('breadcrumb')
    <span>Operasional</span>
    <span aria-hidden="true">/</span>
    <span class="font-semibold text-[#1f1b16]">Data Penyewa</span>
@endsection

@section('content')
@php
    $q = trim((string) request('q', ''));
    $sort = request('sort', 'terbaru');
    $total = $penyewas->count();

    $rows = $q === '' ? $penyewas : $penyewas->filter(fn ($p) =>
        str_contains(mb_strtolower((string) $p->nama_lengkap), mb_strtolower($q))
        || str_contains(mb_strtolower((string) $p->nik_ktm), mb_strtolower($q))
        || str_contains(mb_strtolower((string) $p->telepon), mb_strtolower($q))
        || str_contains(mb_strtolower((string) $p->alamat), mb_strtolower($q))
    );

    $rows = $sort === 'nama'
        ? $rows->sortBy('nama_lengkap', SORT_NATURAL | SORT_FLAG_CASE)->values()
        : $rows->values();
@endphp

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1f1b16]">Data Penyewa</h1>
        <p class="text-sm text-[#6e655c] mt-1">Kelola biodata pelanggan, jaminan identitas, dan nomor WhatsApp aktif.</p>
    </div>

    <a href="{{ route('penyewa.create') }}"
       class="btn-tactile group inline-flex items-center justify-center gap-2 bg-[#4a3519] hover:bg-[#362611] text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs shrink-0">
        <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        <span>Tambah Penyewa</span>
    </a>
</div>

@if (session('success'))
    <div class="mb-5">
        <input type="checkbox" id="dismiss-alert" class="sr-only peer">
        <div role="status" class="animate-alert-in peer-checked:hidden flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-xl text-sm">
            <span class="font-medium">{{ session('success') }}</span>
            <label for="dismiss-alert" aria-label="Tutup notifikasi" class="w-7 h-7 inline-flex items-center justify-center rounded-md hover:bg-emerald-100 active:scale-90 transition cursor-pointer font-bold">&times;</label>
        </div>
    </div>
@endif

<section class="bg-white border border-[#e4dccd] rounded-xl shadow-[0_1px_2px_rgba(74,53,25,0.05)] overflow-hidden">
    <div class="px-4 sm:px-5 py-3.5 border-b border-[#ece5d8] flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <search class="w-full lg:max-w-md">
            <form method="GET" action="{{ route('penyewa.index') }}" class="flex items-center gap-2">
                @if ($sort === 'nama') <input type="hidden" name="sort" value="nama"> @endif
                <div class="relative flex-1 min-w-0">
                    <label for="q" class="sr-only">Cari penyewa</label>
                    <svg class="w-4 h-4 text-[#8c8276] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="search" id="q" name="q" value="{{ $q }}"
                        placeholder="Cari nama, NIK/KTM, atau WhatsApp..."
                        class="w-full rounded-lg border border-[#d9d0c0] bg-[#faf7f2]/60 hover:border-[#bfb39e] focus:bg-white pl-9 pr-3 py-2 text-sm text-[#1f1b16] placeholder-[#8c8276] focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none transition-all duration-150">
                </div>
                <button type="submit" class="btn-tactile px-3.5 py-2 rounded-lg text-sm font-semibold bg-white border border-[#d9d0c0] text-[#4a3519] hover:bg-[#faf7f2] cursor-pointer">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('penyewa.index', $sort === 'nama' ? ['sort' => 'nama'] : []) }}"
                       class="px-2.5 py-2 text-sm font-medium text-[#6e655c] hover:text-[#1f1b16]">Reset</a>
                @endif
            </form>
        </search>

        <div class="flex items-center justify-between sm:justify-end gap-3 text-xs">
            <span class="text-[#6e655c] tabular-nums">
                @if ($q !== '')
                    <strong class="font-semibold text-[#1f1b16]">{{ $rows->count() }}</strong> dari {{ $total }} penyewa
                @else
                    <strong class="font-semibold text-[#1f1b16]">{{ $total }}</strong> penyewa
                @endif
            </span>
            <div class="inline-flex rounded-lg border border-[#e4dccd] bg-[#faf7f2] p-0.5" role="group" aria-label="Urutkan">
                @foreach (['terbaru' => 'Terbaru', 'nama' => 'A–Z'] as $val => $label)
                    @php $isActiveSort = ($val === 'nama') ? ($sort === 'nama') : ($sort !== 'nama'); @endphp
                    <a href="{{ route('penyewa.index', array_filter(['q' => $q !== '' ? $q : null, 'sort' => $val === 'nama' ? 'nama' : null])) }}"
                       @if($isActiveSort) aria-current="true" @endif
                       class="relative px-3 py-1 rounded-md font-medium transition-colors duration-150 active:scale-95 {{ $isActiveSort ? 'text-[#4a3519] font-semibold' : 'text-[#6e655c] hover:text-[#1f1b16]' }}">
                        @if ($isActiveSort)
                            <span aria-hidden="true" class="absolute inset-0 rounded-md bg-white shadow-2xs" style="view-transition-name: filter-pill;"></span>
                        @endif
                        <span class="relative z-10">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#faf7f2] border-b border-[#ece5d8] text-[11px] font-semibold uppercase tracking-wider text-[#7a7064]">
                    <th class="py-3 px-4 w-12">No</th>
                    <th class="py-3 px-4">Penyewa</th>
                    <th class="py-3 px-4">NIK / KTM</th>
                    <th class="py-3 px-4">Telepon / WA</th>
                    <th class="py-3 px-4">Alamat</th>
                    <th class="py-3 px-4 text-right w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0eae0] text-sm">
                @forelse ($rows as $index => $penyewa)
                    @php
                        $init = collect(explode(' ', trim($penyewa->nama_lengkap)))->filter()->take(2)
                            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'P';
                        $popId = 'hapus-' . $penyewa->id_penyewa;
                    @endphp
                    <tr class="group hover:bg-[#fcfaf6] transition-colors duration-150">
                        <td class="py-3.5 px-4 text-[#8c8276] tabular-nums">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#efe8da] text-[#4a3519] text-xs font-bold inline-flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105" aria-hidden="true">{{ $init }}</span>
                                <div>
                                    <p class="font-semibold text-[#1f1b16] leading-tight">{{ $penyewa->nama_lengkap }}</p>
                                    <p class="text-[11px] text-[#8c8276] tabular-nums">#{{ str_pad((string) $penyewa->id_penyewa, 4, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-[#faf7f2] border border-[#ece5d8] font-mono text-xs text-[#4a3519] tabular-nums">{{ $penyewa->nik_ktm }}</span>
                        </td>
                        <td class="py-3.5 px-4 tabular-nums text-[#1f1b16] whitespace-nowrap">{{ $penyewa->telepon }}</td>
                        <td class="py-3.5 px-4 text-[#595147] max-w-xs truncate" title="{{ $penyewa->alamat }}">{{ $penyewa->alamat }}</td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('penyewa.edit', $penyewa->id_penyewa) }}"
                                   class="px-2.5 py-1.5 rounded-md text-xs font-semibold text-[#4a3519] hover:bg-[#efe8da] active:scale-95 transition-all duration-150">Edit</a>

                                <button type="button" popovertarget="{{ $popId }}"
                                    class="px-2.5 py-1.5 rounded-md text-xs font-semibold text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-150 cursor-pointer">Hapus</button>

                                <div id="{{ $popId }}" popover="auto" class="m-auto w-[min(92vw,24rem)] rounded-xl border border-[#e4dccd] bg-white p-0 shadow-2xl text-left whitespace-normal">
                                    <div class="p-5">
                                        <h2 class="text-base font-bold text-[#1f1b16]">Hapus Data Penyewa?</h2>
                                        <p class="text-sm text-[#595147] mt-1.5 leading-relaxed">
                                            Data <strong class="text-[#1f1b16]">{{ $penyewa->nama_lengkap }}</strong> (<span class="font-mono text-xs">{{ $penyewa->nik_ktm }}</span>) akan dihapus permanen.
                                        </p>
                                    </div>
                                    <div class="px-5 py-3 bg-[#faf7f2] border-t border-[#e4dccd] flex justify-end gap-2">
                                        <button type="button" popovertarget="{{ $popId }}" popovertargetaction="hide"
                                            class="btn-tactile px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-[#d9d0c0] text-[#595147] hover:bg-[#f3ede2] cursor-pointer">Batal</button>
                                        <form action="{{ route('penyewa.destroy', $penyewa->id_penyewa) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-tactile px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 hover:bg-red-700 text-white cursor-pointer">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 px-4 text-center">
                            <p class="text-sm font-semibold text-[#1f1b16]">
                                {{ $q !== '' ? 'Data tidak ditemukan' : 'Belum ada data penyewa' }}
                            </p>
                            <p class="text-xs text-[#6e655c] mt-1">
                                {{ $q !== '' ? 'Tidak ada hasil untuk "' . $q . '".' : 'Tambahkan penyewa pertama untuk memulai pencatatan sewa.' }}
                            </p>
                            <div class="mt-4">
                                @if ($q !== '')
                                    <a href="{{ route('penyewa.index') }}" class="btn-tactile inline-block px-3.5 py-2 rounded-lg text-xs font-semibold bg-white border border-[#d9d0c0] text-[#595147] hover:bg-[#faf7f2]">Tampilkan Semua</a>
                                @else
                                    <a href="{{ route('penyewa.create') }}" class="btn-tactile inline-block px-3.5 py-2 rounded-lg text-xs font-semibold bg-[#4a3519] hover:bg-[#362611] text-white">Tambah Penyewa</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
