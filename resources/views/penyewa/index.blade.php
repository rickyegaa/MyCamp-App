@extends('layouts.app')

@section('title', 'Data Penyewa')

@section('breadcrumb')
    <span>Operasional</span>
    <span aria-hidden="true">/</span>
    <span class="font-semibold text-[#1f1b16]">Data Penyewa</span>
@endsection

@push('styles')
<style>
    .btn-edit-mycamp {
        background-color: #F4EFE6;
        color: #4A3516 !important;
        border: 1px solid #E2DBD0;
        font-weight: 600;
        border-radius: 8px;
        font-size: 0.8rem;
        padding: 0.3rem 0.75rem;
        transition: all 0.18s ease;
    }
    .btn-edit-mycamp:hover {
        background-color: #4A3516 !important;
        color: #FFFFFF !important;
        border-color: #4A3516 !important;
    }
</style>
@endpush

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
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1f1b16] mb-1">Data Penyewa</h1>
        <p class="text-sm text-[#6e655c] mb-0">Kelola biodata pelanggan, jaminan identitas, dan nomor WhatsApp aktif.</p>
    </div>

    <a href="{{ route('penyewa.create') }}"
       class="btn-tactile group inline-flex items-center justify-center gap-2 bg-[#4a3519] hover:bg-[#362611] text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs shrink-0"
       style="color: #ffffff !important;">
        <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        <span>Tambah Penyewa</span>
    </a>
</div>

<section class="bg-white border border-[#e4dccd] rounded-xl shadow-[0_1px_2px_rgba(74,53,25,0.05)] overflow-hidden">
    <div class="px-4 sm:px-5 py-3.5 border-b border-[#ece5d8] flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <search class="w-full lg:max-w-md">
            <form method="GET" action="{{ route('penyewa.index') }}" class="flex items-center gap-2 m-0">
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
        <table class="w-full text-left border-collapse align-middle">
            <thead>
                <tr class="bg-[#faf7f2] border-b border-[#ece5d8] text-[11px] font-semibold uppercase tracking-wider text-[#7a7064]">
                    <th class="py-3 px-4 w-12">No</th>
                    <th class="py-3 px-4">Penyewa</th>
                    <th class="py-3 px-4">NIK / KTM</th>
                    <th class="py-3 px-4">Telepon / WA</th>
                    <th class="py-3 px-4">Alamat</th>
                    <th class="py-3 px-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0eae0] text-sm">
                @forelse ($rows as $index => $penyewa)
                    @php
                        $init = collect(explode(' ', trim($penyewa->nama_lengkap)))->filter()->take(2)
                            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'P';
                    @endphp
                    <tr class="group hover:bg-[#fcfaf6] transition-colors duration-150">
                        <td class="py-3.5 px-4 text-[#8c8276] tabular-nums align-middle">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                      style="width: 36px; height: 36px; background-color: #efe8da; color: #4a3519; font-size: 0.75rem;"
                                      aria-hidden="true">{{ $init }}</span>
                                <div class="text-start">
                                    <div class="fw-semibold text-[#1f1b16]" style="line-height: 1.25;">{{ $penyewa->nama_lengkap }}</div>
                                    <div class="text-[11px] text-[#8c8276] tabular-nums" style="line-height: 1.2; margin-top: 2px;">#{{ str_pad((string) $penyewa->id_penyewa, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-[#faf7f2] border border-[#ece5d8] font-mono text-xs text-[#4a3519] tabular-nums">{{ $penyewa->nik_ktm }}</span>
                        </td>
                        <td class="py-3.5 px-4 tabular-nums text-[#1f1b16] whitespace-nowrap align-middle">{{ $penyewa->telepon }}</td>
                        <td class="py-3.5 px-4 text-[#595147] max-w-xs truncate align-middle" title="{{ $penyewa->alamat }}">{{ $penyewa->alamat }}</td>
                        <td class="py-3.5 px-4 text-end whitespace-nowrap align-middle">
                            <div class="d-inline-flex align-items-center gap-2">
                                <a href="{{ route('penyewa.edit', $penyewa->id_penyewa) }}" class="btn btn-sm btn-edit-mycamp">
                                    Edit
                                </a>

                                <form action="{{ route('penyewa.destroy', $penyewa->id_penyewa) }}" method="POST" class="d-inline m-0 form-hapus-penyewa" data-nama="{{ $penyewa->nama_lengkap }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-penyewa"
                                        style="border-radius: 8px; font-weight: 600; font-size: 0.8rem; padding: 0.3rem 0.75rem;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 px-4 text-center">
                            <p class="text-sm font-semibold text-[#1f1b16] mb-1">
                                {{ $q !== '' ? 'Data tidak ditemukan' : 'Belum ada data penyewa' }}
                            </p>
                            <p class="text-xs text-[#6e655c] mb-0">
                                {{ $q !== '' ? 'Tidak ada hasil untuk "' . $q . '".' : 'Tambahkan penyewa pertama untuk memulai pencatatan sewa.' }}
                            </p>
                            <div class="mt-4">
                                @if ($q !== '')
                                    <a href="{{ route('penyewa.index') }}" class="btn-tactile inline-block px-3.5 py-2 rounded-lg text-xs font-semibold bg-white border border-[#d9d0c0] text-[#595147] hover:bg-[#faf7f2]">Tampilkan Semua</a>
                                @else
                                    <a href="{{ route('penyewa.create') }}" class="btn-tactile inline-block px-3.5 py-2 rounded-lg text-xs font-semibold bg-[#4a3519] hover:bg-[#362611] text-white" style="color: #ffffff !important;">Tambah Penyewa</a>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-hapus-penyewa').forEach(btn => {
        btn.addEventListener('click', function () {
            const form = this.closest('.form-hapus-penyewa');
            const nama = form.getAttribute('data-nama');

            Swal.fire({
                title: 'Hapus Data Penyewa?',
                text: `Data ${nama} akan dihapus permanen dari sistem.`,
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
});
</script>
@endpush