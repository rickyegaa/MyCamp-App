<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyCamp') — Sistem Kasir Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & Icons untuk Komponen Modal & Tabel Modul Transaksi/Pengembalian -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    @vite(['resources/css/app.css'])
    <script>try{if(localStorage.getItem('mycamp.sidebar')==='collapsed')document.documentElement.dataset.sidebar='collapsed';}catch(e){}</script>
    <style>
        html { font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
        a { text-decoration: none; color: inherit; }
        #app-sidebar nav a:not([aria-current="page"]),
        #mobile-nav nav a:not(.bg-\[\#4a3519\]) { color: #595147 !important; }
        #app-sidebar nav a:not([aria-current="page"]):hover,
        #mobile-nav nav a:not(.bg-\[\#4a3519\]):hover { color: #362611 !important; }
        #app-sidebar nav a[aria-current="page"] { color: #ffffff !important; }
        ::selection { background: #efe8da; color: #362611; }

        /* Penyesuaian Font & Radius SweetAlert2 agar menyatu dengan UI MyCamp */
        .swal2-popup {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            border-radius: 16px !important;
            border: 1px solid #e4dccd !important;
        }
        .swal2-title { color: #1f1b16 !important; font-weight: 700 !important; }
        .swal2-html-container { color: #595147 !important; font-size: 0.92rem !important; }
        .swal2-confirm, .swal2-cancel { border-radius: 9px !important; font-weight: 600 !important; }

        /* Merapikan kolom tabel Data Penyewa agar lingkaran inisial & nama lurus rata kiri */
        main table td:nth-child(2) > div {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }

        @media (prefers-reduced-motion: no-preference) {
            @view-transition { navigation: auto; }
            ::view-transition-group(filter-pill),
            ::view-transition-group(nav-pill) {
                animation-duration: 240ms;
                animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
            }
            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation-duration: 160ms;
            }
            ::view-transition-old(app-sidebar),
            ::view-transition-new(app-sidebar),
            ::view-transition-old(app-topbar),
            ::view-transition-new(app-topbar) {
                animation: none;
            }
        }
        [popover] {
            opacity: 0;
            translate: 0 6px;
            transition: opacity 180ms cubic-bezier(0.16, 1, 0.3, 1), translate 180ms cubic-bezier(0.16, 1, 0.3, 1), overlay 180ms, display 180ms;
            transition-behavior: allow-discrete;
        }
        [popover]:popover-open { opacity: 1; translate: 0 0; }
        #mobile-nav { translate: -100% 0; }
        #mobile-nav:popover-open { translate: 0 0; }
        [popover]::backdrop {
            background: rgba(31, 27, 22, 0.45);
            backdrop-filter: blur(2px);
            opacity: 0;
            transition: opacity 180ms ease, overlay 180ms, display 180ms;
            transition-behavior: allow-discrete;
        }
        [popover]:popover-open::backdrop { opacity: 1; }
        @starting-style {
            [popover]:popover-open { opacity: 0; translate: 0 6px; }
            #mobile-nav:popover-open { opacity: 0; translate: -100% 0; }
            [popover]:popover-open::backdrop { opacity: 0; }
        }
        #app-sidebar { transition: width 200ms cubic-bezier(0.22, 1, 0.36, 1), opacity 150ms ease; }
        html[data-sidebar="collapsed"] #app-sidebar { width: 0; border-right-width: 0; opacity: 0; overflow: hidden; visibility: hidden; }
        html[data-sidebar="collapsed"] #sidebar-toggle { background-color: #efe8da; color: #4a3519; }
        html[data-sidebar="collapsed"] #sidebar-toggle .sidebar-pane { opacity: 0.25; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-dvh bg-[#f6f2ea] text-[#1f1b16] antialiased caret-[#4a3519]"
    data-swal-success="{{ session('success') ?? '' }}"
    data-swal-error="{{ session('error') ?? '' }}"
    data-swal-errors='@json($errors->all())'>

@php
    $user = auth()->user();
    // Jika sedang preview di branch fitur/katalog-alat (belum login), tetap tampilkan menu Admin
    $isAdmin = $user ? (strtolower($user->role->nama_role ?? '') === 'admin') : true;
    $displayName = $user->nama_lengkap ?? 'Ardillan (Preview)';
    $initials = collect(explode(' ', trim($displayName)))->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'MC';
    $homeUrl = Route::has('penyewa.index') ? route('penyewa.index') : route('peralatan.index');

    $navGroups = [
        'Operasional' => [
            ['label' => 'Data Penyewa', 'route' => 'penyewa.index', 'url' => '/penyewa', 'match' => ['penyewa', 'penyewa/*'], 'always_active' => false, 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
            ['label' => 'Transaksi Sewa', 'route' => 'penyewaan.index', 'url' => '/penyewaan', 'match' => 'penyewaan*', 'always_active' => false, 'icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z'],
            ['label' => 'Pengembalian', 'route' => 'pengembalian.index', 'url' => '/pengembalian', 'match' => 'pengembalian*', 'always_active' => false, 'icon' => 'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3'],
        ],
    ];
    if ($isAdmin) {
        $navGroups['Admin'] = [
            ['label' => 'Akun Petugas', 'route' => 'akun.index', 'url' => '/akun', 'match' => 'akun*', 'always_active' => false, 'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z'],
            ['label' => 'Stok Peralatan', 'route' => 'peralatan.index', 'url' => '/peralatan', 'match' => 'peralatan*', 'always_active' => false, 'icon' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z'],
            ['label' => 'Kategori Alat', 'route' => 'kategori.index', 'url' => '/kategori', 'match' => 'kategori*', 'always_active' => false, 'icon' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z'],
            ['label' => 'Laporan', 'route' => 'laporan.index', 'url' => '/laporan', 'match' => 'laporan*', 'always_active' => false, 'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z'],
        ];
    }
@endphp

<div class="flex min-h-dvh">
    <aside id="app-sidebar" class="hidden md:flex md:w-56 lg:w-60 md:flex-col md:justify-between bg-[#fbf8f3] border-r border-[#e4dccd] sticky top-0 h-dvh shrink-0 overflow-x-hidden" style="view-transition-name: app-sidebar;">
        <div class="w-56 lg:w-60">
            <a href="{{ $homeUrl }}" class="group flex items-center justify-center px-5 h-14 border-b border-[#e4dccd]" aria-label="MyCamp Beranda">
                <img src="{{ asset('images/logo-mycamp.png') }}" alt="MyCamp" class="h-10 w-auto object-contain transition-transform duration-200 group-hover:scale-[1.04] group-active:scale-[0.97]">
            </a>

            <nav class="p-3 space-y-5" aria-label="Navigasi Utama">
                @foreach ($navGroups as $group => $items)
                    <div>
                        <p class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#8c8276]">{{ $group }}</p>
                        <ul class="space-y-1 ps-0 list-none">
                            @foreach ($items as $item)
                                @php
                                    $exists = ($item['always_active'] ?? false) || Route::has($item['route']);
                                    $href = Route::has($item['route']) ? route($item['route']) : url($item['url']);
                                    $active = $exists && (request()->routeIs($item['route']) || request()->is($item['match']));
                                @endphp
                                <li>
                                    @if ($exists)
                                        <a href="{{ $href }}" @if($active) aria-current="page" @endif
                                           class="relative group flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] transition-all duration-150 active:scale-[0.98] {{ $active ? 'text-white font-semibold' : 'text-[#595147] hover:bg-[#efe8da]/70 hover:text-[#362611] font-medium' }}">
                                            @if ($active)
                                                <span aria-hidden="true" class="absolute inset-0 rounded-lg bg-[#4a3519] shadow-xs" style="view-transition-name: nav-pill;"></span>
                                            @endif
                                            <svg class="relative z-10 w-4 h-4 shrink-0 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                                            <span class="relative z-10 truncate">{{ $item['label'] }}</span>
                                        </a>
                                    @else
                                        <span class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-[13px] text-[#a3998d] cursor-not-allowed">
                                            <span class="flex items-center gap-2.5 truncate">
                                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                                                <span class="truncate">{{ $item['label'] }}</span>
                                            </span>
                                            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-[#efe8da]/80 text-[#7a7064]">Segera</span>
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </div>

        <div class="w-56 lg:w-60 p-3 border-t border-[#e4dccd]">
            <div class="flex items-center gap-2.5 px-2 py-1.5">
                <div class="w-8 h-8 rounded-lg bg-[#4a3519] text-white text-xs font-bold flex items-center justify-center shrink-0" aria-hidden="true">{{ $initials }}</div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-[#1f1b16] truncate mb-0">{{ $displayName }}</p>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#7a7064] mb-0">{{ $user->role->nama_role ?? 'Admin' }}</p>
                </div>
                @if (Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" title="Keluar" aria-label="Keluar"
                            class="group w-8 h-8 rounded-lg inline-flex items-center justify-center text-[#6e655c] hover:text-red-700 hover:bg-red-50 active:scale-90 transition-all duration-150 cursor-pointer border-0 bg-transparent">
                            <svg class="w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-30 h-14 bg-[#fffdf9]/90 backdrop-blur-md border-b border-[#e4dccd] px-4 sm:px-6 flex items-center justify-between gap-4" style="view-transition-name: app-topbar;">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button" popovertarget="mobile-nav" aria-label="Buka menu"
                    class="md:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg text-[#595147] hover:text-[#1f1b16] hover:bg-[#efe8da]/70 active:scale-95 transition-all duration-150 cursor-pointer border-0 bg-transparent">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
                <button type="button" id="sidebar-toggle" aria-controls="app-sidebar" aria-expanded="true" aria-label="Sembunyikan sidebar" title="Sembunyikan sidebar"
                    class="hidden md:inline-flex items-center justify-center w-8 h-8 rounded-lg text-[#6e655c] hover:text-[#4a3519] hover:bg-[#efe8da]/70 active:scale-95 transition-all duration-150 cursor-pointer border-0 bg-transparent">
                    <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3.5" y="4.5" width="17" height="15" rx="2.5"/>
                        <path class="sidebar-pane transition-opacity duration-150" d="M4.5 5.5h4.5v13H4.5a1 1 0 0 1-1-1v-11a1 1 0 0 1 1-1Z" fill="currentColor" stroke="none" opacity="0.16"/>
                        <path stroke-linecap="round" d="M9.25 4.5v15"/>
                    </svg>
                </button>
                <span class="hidden md:block h-4 w-px bg-[#e4dccd]" aria-hidden="true"></span>
                <a href="{{ $homeUrl }}" class="md:hidden flex items-center" aria-label="MyCamp Beranda">
                    <img src="{{ asset('images/logo-mycamp.png') }}" alt="MyCamp" class="h-8 w-auto object-contain transition-transform duration-150 active:scale-95">
                </a>
                <nav aria-label="Breadcrumb" class="hidden md:flex items-center gap-2 text-xs text-[#7a7064]">
                    @if(request()->is('penyewaan*') || request()->is('pengembalian*'))
                        <span>Operasional</span>
                        <span>/</span>
                        <span class="font-semibold text-[#1f1b16]">@yield('breadcrumb')</span>
                    @else
                        @yield('breadcrumb')
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-2.5 text-xs">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#faf7f2] border border-[#e4dccd] text-[#595147] font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse" aria-hidden="true"></span>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y') }}</span>
                </span>
                <span class="md:hidden text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded bg-[#efe8da] text-[#4a3519]">
                    {{ $user->role->nama_role ?? 'Admin' }}
                </span>
            </div>
        </header>

        <div id="mobile-nav" popover="auto" class="m-0 fixed inset-y-0 left-0 w-72 max-w-[85vw] h-dvh max-h-dvh bg-[#fbf8f3] border-r border-[#e4dccd] p-0 shadow-2xl open:flex flex-col justify-between">
            <div>
                <div class="px-4 h-14 border-b border-[#e4dccd] flex items-center justify-between">
                    <img src="{{ asset('images/logo-mycamp.png') }}" alt="MyCamp" class="h-8 w-auto object-contain">
                    <button type="button" popovertarget="mobile-nav" popovertargetaction="hide" aria-label="Tutup menu"
                        class="w-8 h-8 rounded-lg border border-[#e4dccd] bg-white text-[#595147] hover:bg-[#faf7f2] active:scale-90 transition cursor-pointer inline-flex items-center justify-center">&times;</button>
                </div>
                <nav class="p-3 space-y-4">
                    @foreach ($navGroups as $group => $items)
                        <div>
                            <p class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#8c8276]">{{ $group }}</p>
                            <ul class="space-y-1 ps-0 list-none">
                                @foreach ($items as $item)
                                    @php
                                        $exists = ($item['always_active'] ?? false) || Route::has($item['route']);
                                        $href = Route::has($item['route']) ? route($item['route']) : url($item['url']);
                                        $active = $exists && (request()->routeIs($item['route']) || request()->is($item['match']));
                                    @endphp
                                    <li>
                                        @if ($exists)
                                            <a href="{{ $href }}" class="block px-3 py-2 rounded-lg text-sm {{ $active ? 'bg-[#4a3519] text-white font-semibold' : 'text-[#595147]' }}">{{ $item['label'] }}</a>
                                        @else
                                            <span class="flex items-center justify-between px-3 py-2 text-sm text-[#a3998d]"><span>{{ $item['label'] }}</span><span class="text-[10px]">Segera</span></span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>
            </div>
            <div class="w-56 lg:w-60 p-3 border-t border-[#e4dccd]">
                <p class="text-xs font-semibold text-[#1f1b16] mb-2 truncate">{{ $displayName }}</p>
                @if (Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2 rounded-lg text-xs font-semibold border border-[#e4dccd] bg-white text-[#595147] hover:text-red-700 cursor-pointer">Keluar</button>
                    </form>
                @endif
            </div>
        </div>

        <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 flex-1">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const successMsg = body.dataset.swalSuccess;
    const errorMsg = body.dataset.swalError;
    let validationErrors = [];

    try {
        validationErrors = JSON.parse(body.dataset.swalErrors || '[]');
    } catch (e) {}

    if (successMsg) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: successMsg,
            confirmButtonColor: '#4A3516',
            timer: 3000,
            timerProgressBar: true
        });
    }

    if (errorMsg) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memproses!',
            text: errorMsg,
            confirmButtonColor: '#4A3516'
        });
    }

    if (validationErrors.length > 0) {
        const listHtml = validationErrors.map(err => `<li>${err}</li>`).join('');
        Swal.fire({
            icon: 'warning',
            title: 'Periksa Inputan Anda',
            html: `<ul style="text-align:left; margin:0; padding-left:1.2rem;">${listHtml}</ul>`,
            confirmButtonColor: '#4A3516'
        });
    }
});
</script>

<script>
    (() => {
        const btn = document.getElementById('sidebar-toggle');
        if (!btn) return;
        const root = document.documentElement;
        const sync = () => {
            const collapsed = root.dataset.sidebar === 'collapsed';
            const label = collapsed ? 'Tampilkan sidebar' : 'Sembunyikan sidebar';
            btn.setAttribute('aria-expanded', String(!collapsed));
            btn.setAttribute('aria-label', label);
            btn.title = label;
        };
        sync();
        btn.addEventListener('click', () => {
            const next = root.dataset.sidebar === 'collapsed' ? '' : 'collapsed';
            if (next) root.dataset.sidebar = next; else delete root.dataset.sidebar;
            try { localStorage.setItem('mycamp.sidebar', next); } catch (e) {}
            sync();
        });
    })();
</script>

@stack('scripts')
</body>
</html>