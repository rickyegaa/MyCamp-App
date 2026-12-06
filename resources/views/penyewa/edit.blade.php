@extends('layouts.app')

@section('title', 'Edit Penyewa')

@section('breadcrumb')
    <span>Operasional</span>
    <span aria-hidden="true">/</span>
    <a href="{{ route('penyewa.index') }}" class="hover:text-[#1f1b16]">Data Penyewa</a>
    <span aria-hidden="true">/</span>
    <span class="font-semibold text-[#1f1b16]">Edit</span>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('penyewa.index') }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-[#6e655c] hover:text-[#4a3519] transition-colors mb-2">
            <span class="inline-block transition-transform duration-150 group-hover:-translate-x-1" aria-hidden="true">&larr;</span> Kembali ke Data Penyewa
        </a>
        <div class="flex items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1f1b16]">Edit Data Penyewa</h1>
            <span class="text-xs font-mono font-semibold text-[#4a3519] bg-[#efe8da] px-2 py-0.5 rounded tabular-nums">
                #{{ str_pad((string) $penyewa->id_penyewa, 4, '0', STR_PAD_LEFT) }}
            </span>
        </div>
        <p class="text-sm text-[#6e655c] mt-1">Perbarui informasi untuk <strong class="text-[#1f1b16]">{{ $penyewa->nama_lengkap }}</strong>.</p>
    </div>

    <div class="bg-white border border-[#e4dccd] rounded-xl shadow-[0_1px_2px_rgba(74,53,25,0.05)] overflow-hidden">
        <form action="{{ route('penyewa.update', $penyewa->id_penyewa) }}" method="POST" class="p-5 sm:p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nik_ktm" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">NIK / KTM (Jaminan)</label>
                    <input type="text" name="nik_ktm" id="nik_ktm" maxlength="20" value="{{ old('nik_ktm', $penyewa->nik_ktm) }}"
                        inputmode="numeric" required
                        class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm font-mono text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('nik_ktm') border-red-500 @enderror">
                    @error('nik_ktm') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="telepon" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">No. Telepon / WhatsApp</label>
                    <input type="tel" name="telepon" id="telepon" maxlength="15" value="{{ old('telepon', $penyewa->telepon) }}"
                        autocomplete="tel" required
                        class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('telepon') border-red-500 @enderror">
                    @error('telepon') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="nama_lengkap" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" maxlength="64" value="{{ old('nama_lengkap', $penyewa->nama_lengkap) }}"
                    autocomplete="name" required
                    class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('nama_lengkap') border-red-500 @enderror">
                @error('nama_lengkap') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">Alamat Domisili</label>
                <textarea name="alamat" id="alamat" rows="3" autocomplete="street-address" required
                    class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('alamat') border-red-500 @enderror">{{ old('alamat', $penyewa->alamat) }}</textarea>
                @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#f0eae0]">
                <a href="{{ route('penyewa.index') }}"
                   class="btn-tactile px-4 py-2.5 rounded-lg text-sm font-semibold border border-[#d9d0c0] bg-white text-[#595147] hover:bg-[#faf7f2]">Batal</a>
                <button type="submit"
                    class="btn-tactile px-5 py-2.5 rounded-lg text-sm font-semibold bg-[#4a3519] hover:bg-[#362611] text-white shadow-xs cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
