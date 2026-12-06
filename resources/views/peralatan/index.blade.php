@extends('layouts.app')
@section('title', 'Stok Peralatan')

@section('breadcrumb')
    <span>Admin</span>
    <span>/</span>
    <span class="font-semibold text-[#1f1b16]">Stok Peralatan</span>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1" style="color: #1f1b16;">Katalog & Stok Peralatan</h1>
        <p class="small mb-0" style="color: #6e655c;">Kelola daftar perlengkapan outdoor, harga sewa harian, ketersediaan stok, dan status kondisi alat.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('kategori.index') }}" class="btn btn-sm px-3 py-2 fw-semibold" style="background-color: #efe8da; color: #4a3519; border: 1px solid #e4dccd; border-radius: 10px;">
            <i class="bi bi-tags me-1"></i> Kelola Kategori
        </a>
        <a href="{{ route('peralatan.create') }}" class="btn btn-sm text-white px-3 py-2 fw-semibold shadow-xs" style="background-color: #4a3519; border-radius: 10px;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Alat
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4" style="background-color: #fffdf9; border: 1px solid #e4dccd !important; border-radius: 14px;">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0" style="border-color: #e4dccd; color: #7a7064;"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0" style="border-color: #e4dccd;" placeholder="Cari nama atau kode alat...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm" style="border-color: #e4dccd;">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="kondisi" class="form-select form-select-sm" style="border-color: #e4dccd;">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" @selected(request('kondisi') == 'baik')>Baik</option>
                    <option value="perlu_perbaikan" @selected(request('kondisi') == 'perlu_perbaikan')>Perlu Perbaikan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm text-white fw-semibold w-100" style="background-color: #4a3519; border-radius: 8px;">Filter</button>
                @if(request()->hasAny(['q', 'kategori', 'kondisi']))
                    <a href="{{ route('peralatan.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabel Peralatan -->
<div class="card border-0 shadow-sm overflow-hidden" style="background-color: #fffdf9; border: 1px solid #e4dccd !important; border-radius: 14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background-color: #fbf8f3; border-bottom: 1px solid #e4dccd;">
                <tr class="text-uppercase" style="font-size: 11px; letter-spacing: 0.05em; color: #7a7064;">
                    <th class="ps-4 py-3">Foto</th>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Nama Alat</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Harga / Hari</th>
                    <th class="py-3">Stok (Tersedia/Total)</th>
                    <th class="py-3">Kondisi</th>
                    <th class="pe-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($peralatan as $p)
                <tr style="border-bottom: 1px solid #f0ebe1;">
                    <td class="ps-4 py-3">
                        @if ($p->foto)
                            <img src="{{ asset('storage/'.$p->foto) }}" alt="{{ $p->nama_alat }}" width="48" height="48" class="rounded-3 object-fit-cover border" style="border-color: #e4dccd !important;">
                        @else
                            <div class="rounded-3 d-flex align-items-center justify-content-center fw-semibold" style="width:48px; height:48px; background-color: #efe8da; color: #7a7064; font-size: 11px;">N/A</div>
                        @endif
                    </td>
                    <td><span class="badge fw-semibold" style="background-color: #efe8da; color: #4a3519;">{{ $p->kode_alat }}</span></td>
                    <td class="fw-semibold" style="color: #1f1b16;">{{ $p->nama_alat }}</td>
                    <td style="color: #595147;">{{ $p->kategori->nama_kategori ?? '-' }}</td>
                    <td class="fw-semibold" style="color: #362611;">Rp {{ number_format($p->harga_sewa_per_hari, 0, ',', '.') }}</td>
                    <td>
                        <span class="fw-bold {{ $p->stok_tersedia == 0 ? 'text-danger' : 'text-dark' }}">{{ $p->stok_tersedia }}</span>
                        <span style="color: #8c8276;">/ {{ $p->stok_total }}</span>
                    </td>
                    <td>
                        @if ($p->status_kondisi === 'baik')
                            <span class="badge rounded-pill px-2.5 py-1" style="background-color: #dcfce7; color: #166534; font-weight: 600;">Baik</span>
                        @else
                            <span class="badge rounded-pill px-2.5 py-1" style="background-color: #fef3c7; color: #92400e; font-weight: 600;">Perlu Perbaikan</span>
                        @endif
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('peralatan.edit', $p) }}" class="btn btn-sm px-2.5" style="background-color: #fbf8f3; border: 1px solid #e4dccd; color: #4a3519; border-radius: 8px;" title="Edit">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('peralatan.destroy', $p) }}" method="POST" class="d-inline form-hapus">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger px-2.5 btn-konfirmasi-hapus" data-nama="{{ $p->nama_alat }}" style="border-radius: 8px;" title="Hapus">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5" style="color: #7a7064;">Belum ada data peralatan outdoor.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $peralatan->links('pagination::bootstrap-5') }}</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-konfirmasi-hapus').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        const nama = this.dataset.nama;
        Swal.fire({
            title: 'Hapus Peralatan?',
            text: `Data "${nama}" akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6e655c',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush