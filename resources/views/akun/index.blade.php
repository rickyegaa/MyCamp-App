@extends('layouts.app')

@section('title', 'Akun Petugas')

@section('breadcrumb')
    <span>Admin</span>
    <span aria-hidden="true">/</span>
    <span class="font-semibold text-[#1f1b16]">Akun Petugas</span>
@endsection

@section('content')
@php
    $q = trim((string) request('q', ''));
    $roleFilter = strtolower((string) request('role', ''));
    $total = $akuns->count();

    $rows = $akuns->filter(function ($a) use ($q, $roleFilter) {
        if ($roleFilter !== '' && strtolower($a->role->nama_role ?? '') !== $roleFilter) {
            return false;
        }
        if ($q === '') return true;
        $needle = mb_strtolower($q);
        return str_contains(mb_strtolower((string) $a->nama_lengkap), $needle)
            || str_contains(mb_strtolower((string) $a->email), $needle)
            || str_contains(mb_strtolower((string) $a->telepon), $needle);
    })->values();
@endphp

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1f1b16]">Akun Petugas</h1>
        <p class="text-sm text-[#6e655c] mt-1">Kelola akun login Kasir dan Admin beserta status aksesnya.</p>
    </div>

    <a href="{{ route('akun.create') }}"
       class="btn-tactile group inline-flex items-center justify-center gap-2 bg-[#4a3519] hover:bg-[#362611] text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs shrink-0">
        <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        <span>Tambah Akun</span>
    </a>
</div>

@if (session('success'))
    <div class="mb-5">
        <input type="checkbox" id="dismiss-success" class="sr-only peer">
        <div role="status" class="animate-alert-in peer-checked:hidden flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-xl text-sm">
            <span class="font-medium">{{ session('success') }}</span>
            <label for="dismiss-success" aria-label="Tutup notifikasi" class="w-7 h-7 inline-flex items-center justify-center rounded-md hover:bg-emerald-100 active:scale-90 transition cursor-pointer font-bold">&times;</label>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="mb-5">
        <input type="checkbox" id="dismiss-error" class="sr-only peer">
        <div role="alert" class="animate-alert-in peer-checked:hidden flex items-center justify-between gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
            <span class="font-medium">{{ session('error') }}</span>
            <label for="dismiss-error" aria-label="Tutup peringatan" class="w-7 h-7 inline-flex items-center justify-center rounded-md hover:bg-red-100 active:scale-90 transition cursor-pointer font-bold">&times;</label>
        </div>
    </div>
@endif

<section class="bg-white border border-[#e4dccd] rounded-xl shadow-[0_1px_2px_rgba(74,53,25,0.05)] overflow-hidden">
    <div class="px-4 sm:px-5 py-3.5 border-b border-[#ece5d8] flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <search class="w-full lg:max-w-md">
            <form method="GET" action="{{ route('akun.index') }}" class="flex items-center gap-2">
                @if ($roleFilter !== '') <input type="hidden" name="role" value="{{ $roleFilter }}"> @endif
                <div class="relative flex-1 min-w-0">
                    <label for="q" class="sr-only">Cari akun petugas</label>
                    <svg class="w-4 h-4 text-[#8c8276] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="search" id="q" name="q" value="{{ $q }}"
                        placeholder="Cari nama, email, atau telepon..."
                        class="w-full rounded-lg border border-[#d9d0c0] bg-[#faf7f2]/60 hover:border-[#bfb39e] focus:bg-white pl-9 pr-3 py-2 text-sm text-[#1f1b16] placeholder-[#8c8276] focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none transition-all duration-150">
                </div>
                <button type="submit" class="btn-tactile px-3.5 py-2 rounded-lg text-sm font-semibold bg-white border border-[#d9d0c0] text-[#4a3519] hover:bg-[#faf7f2] cursor-pointer">Cari</button>
                @if ($q !== '' || $roleFilter !== '')
                    <a href="{{ route('akun.index') }}" class="px-2.5 py-2 text-sm font-medium text-[#6e655c] hover:text-[#1f1b16]">Reset</a>
                @endif
            </form>
        </search>

        <div class="flex items-center justify-between sm:justify-end gap-3 text-xs">
            <span class="text-[#6e655c] tabular-nums">
                <strong class="font-semibold text-[#1f1b16]">{{ $rows->count() }}</strong>{{ $rows->count() !== $total ? ' dari ' . $total : '' }} akun
            </span>
            <div class="inline-flex rounded-lg border border-[#e4dccd] bg-[#faf7f2] p-0.5" role="group" aria-label="Filter peran">
                @foreach (['' => 'Semua', 'admin' => 'Admin', 'kasir' => 'Kasir'] as $val => $label)
                    @php $isActiveFilter = $roleFilter === $val; @endphp
                    <a href="{{ route('akun.index', array_filter(['q' => $q !== '' ? $q : null, 'role' => $val !== '' ? $val : null])) }}"
                       @if($isActiveFilter) aria-current="true" @endif
                       class="relative px-3 py-1 rounded-md font-medium transition-colors duration-150 active:scale-95 {{ $isActiveFilter ? 'text-[#4a3519] font-semibold' : 'text-[#6e655c] hover:text-[#1f1b16]' }}">
                        @if ($isActiveFilter)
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
                    <th class="py-3 px-4">Petugas</th>
                    <th class="py-3 px-4">Peran</th>
                    <th class="py-3 px-4">Telepon</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0eae0] text-sm">
                @forelse ($rows as $index => $akun)
                    @php
                        $init = collect(explode(' ', trim($akun->nama_lengkap)))->filter()->take(2)
                            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'A';
                        $isSelf = $akun->id_akun === auth()->id();
                        $isRoleAdmin = strtolower($akun->role->nama_role ?? '') === 'admin';
                        $popId = 'hapus-akun-' . $akun->id_akun;
                    @endphp
                    <tr class="group hover:bg-[#fcfaf6] transition-colors duration-150">
                        <td class="py-3.5 px-4 text-[#8c8276] tabular-nums">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full {{ $isRoleAdmin ? 'bg-[#4a3519] text-white' : 'bg-[#efe8da] text-[#4a3519]' }} text-xs font-bold inline-flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105" aria-hidden="true">{{ $init }}</span>
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#1f1b16] leading-tight flex items-center gap-1.5">
                                        <span>{{ $akun->nama_lengkap }}</span>
                                        @if ($isSelf)
                                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-[#efe8da] text-[#4a3519]">Anda</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-[#6e655c] truncate">{{ $akun->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-md {{ $isRoleAdmin ? 'bg-[#4a3519]/10 text-[#4a3519]' : 'bg-[#faf7f2] border border-[#e4dccd] text-[#595147]' }}">
                                {{ $akun->role->nama_role ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 tabular-nums text-[#1f1b16] whitespace-nowrap">{{ $akun->telepon }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if ($akun->status_aktif)
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#6e655c] bg-[#f3ede2] border border-[#dfd6c5] px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#9c9286]" aria-hidden="true"></span>Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('akun.edit', $akun->id_akun) }}"
                                   class="px-2.5 py-1.5 rounded-md text-xs font-semibold text-[#4a3519] hover:bg-[#efe8da] active:scale-95 transition-all duration-150">Edit</a>

                                @if (! $isSelf)
                                    <button type="button" popovertarget="{{ $popId }}"
                                        class="px-2.5 py-1.5 rounded-md text-xs font-semibold text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-150 cursor-pointer">Hapus</button>

                                    <div id="{{ $popId }}" popover="auto" class="m-auto w-[min(92vw,24rem)] rounded-xl border border-[#e4dccd] bg-white p-0 shadow-2xl text-left whitespace-normal">
                                        <div class="p-5">
                                            <h2 class="text-base font-bold text-[#1f1b16]">Hapus Akun Petugas?</h2>
                                            <p class="text-sm text-[#595147] mt-1.5 leading-relaxed">
                                                Akun <strong class="text-[#1f1b16]">{{ $akun->nama_lengkap }}</strong> ({{ $akun->email }}) akan dihapus permanen.
                                            </p>
                                        </div>
                                        <div class="px-5 py-3 bg-[#faf7f2] border-t border-[#e4dccd] flex justify-end gap-2">
                                            <button type="button" popovertarget="{{ $popId }}" popovertargetaction="hide"
                                                class="btn-tactile px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-[#d9d0c0] text-[#595147] hover:bg-[#f3ede2] cursor-pointer">Batal</button>
                                            <form action="{{ route('akun.destroy', $akun->id_akun) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-tactile px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 hover:bg-red-700 text-white cursor-pointer">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 px-4 text-center">
                            <p class="text-sm font-semibold text-[#1f1b16]">Akun tidak ditemukan</p>
                            <p class="text-xs text-[#6e655c] mt-1">Coba ubah kata kunci pencarian atau reset filter peran.</p>
                            <div class="mt-4">
                                <a href="{{ route('akun.index') }}" class="btn-tactile inline-block px-3.5 py-2 rounded-lg text-xs font-semibold bg-white border border-[#d9d0c0] text-[#595147] hover:bg-[#faf7f2]">Tampilkan Semua</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
