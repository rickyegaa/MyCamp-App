@extends('layouts.app')

@section('title', 'Edit Akun Petugas')

@section('breadcrumb')
    <span>Admin</span>
    <span aria-hidden="true">/</span>
    <a href="{{ route('akun.index') }}" class="hover:text-[#1f1b16]">Akun Petugas</a>
    <span aria-hidden="true">/</span>
    <span class="font-semibold text-[#1f1b16]">Edit</span>
@endsection

@section('content')
@php $isSelf = $akun->id_akun === auth()->id(); @endphp

<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('akun.index') }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-[#6e655c] hover:text-[#4a3519] transition-colors mb-2">
            <span class="inline-block transition-transform duration-150 group-hover:-translate-x-1" aria-hidden="true">&larr;</span> Kembali ke Akun Petugas
        </a>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1f1b16]">Edit Akun Petugas</h1>
        <p class="text-sm text-[#6e655c] mt-1">Perbarui akses dan informasi untuk <strong class="text-[#1f1b16]">{{ $akun->nama_lengkap }}</strong>.</p>
    </div>

    @if (session('error'))
        <div role="alert" class="animate-alert-in mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-[#e4dccd] rounded-xl shadow-[0_1px_2px_rgba(74,53,25,0.05)] overflow-hidden">
        <form action="{{ route('akun.update', $akun->id_akun) }}" method="POST" class="p-5 sm:p-6 space-y-5">
            @csrf
            @method('PUT')

            <fieldset>
                <legend class="block text-xs font-semibold text-[#1f1b16] mb-2">Peran Akun</legend>
                @if ($isSelf)
                    <input type="hidden" name="role_id" value="{{ $akun->role_id }}">
                @endif
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($roles as $role)
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg border border-[#d9d0c0] bg-[#faf7f2]/50 has-checked:border-[#4a3519] has-checked:bg-[#efe8da]/60 transition-all duration-150 {{ $isSelf ? 'opacity-70 cursor-not-allowed' : 'cursor-pointer' }}">
                            <input type="radio" name="role_id" value="{{ $role->id_role }}"
                                class="accent-[#4a3519]"
                                @checked((int) old('role_id', $akun->role_id) === (int) $role->id_role)
                                @disabled($isSelf) required>
                            <span class="text-sm font-semibold text-[#1f1b16]">{{ $role->nama_role }}</span>
                        </label>
                    @endforeach
                </div>
                @if ($isSelf)
                    <p class="text-xs text-[#6e655c] mt-1.5">Peran dan status akun yang sedang digunakan tidak dapat diubah.</p>
                @endif
                @error('role_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </fieldset>

            <div>
                <label for="nama_lengkap" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" maxlength="64" value="{{ old('nama_lengkap', $akun->nama_lengkap) }}"
                    autocomplete="name" required
                    class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('nama_lengkap') border-red-500 @enderror">
                @error('nama_lengkap') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">Email Login</label>
                    <input type="email" name="email" id="email" maxlength="64" value="{{ old('email', $akun->email) }}"
                        autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" required
                        class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="telepon" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">No. Telepon</label>
                    <input type="tel" name="telepon" id="telepon" maxlength="13" value="{{ old('telepon', $akun->telepon) }}"
                        autocomplete="tel" inputmode="tel" required
                        class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#1f1b16] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('telepon') border-red-500 @enderror">
                    @error('telepon') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#1f1b16] mb-1.5">Password Baru <span class="font-normal text-[#8c8276]">(opsional)</span></label>
                <input type="password" name="password" id="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengganti password" autocomplete="new-password"
                    class="w-full rounded-lg border border-[#d9d0c0] hover:border-[#bfb39e] bg-white px-3.5 py-2.5 text-sm text-[#1f1b16] placeholder-[#999084] transition-all duration-150 focus:border-[#4a3519] focus:ring-2 focus:ring-[#4a3519]/15 focus:outline-none @error('password') border-red-500 @enderror">
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                @if ($isSelf)
                    <input type="hidden" name="status_aktif" value="1">
                @endif
                <input type="checkbox" name="status_aktif" id="status_aktif" value="1"
                    class="w-4 h-4 rounded accent-[#4a3519]"
                    @checked(old('status_aktif', $akun->status_aktif))
                    @disabled($isSelf)>
                <label for="status_aktif" class="text-sm text-[#595147] select-none {{ $isSelf ? 'opacity-70' : 'cursor-pointer' }}">Akun aktif (diizinkan login)</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#f0eae0]">
                <a href="{{ route('akun.index') }}"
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
