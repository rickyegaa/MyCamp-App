@extends('layouts.app')
@section('title', 'Kategori Peralatan')

@section('breadcrumb')
    <span>Admin</span>
    <span>/</span>
    <span class="font-semibold text-[#1f1b16]">Kategori Alat</span>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1" style="color: #1f1b16;">Kategori Peralatan</h1>
        <p class="small mb-0" style="color: #6e655c;">Kelompokkan perlengkapan camping berdasarkan jenis dan fungsinya.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('peralatan.index') }}" class="btn btn-sm px-3 py-2 fw-semibold" style="background-color: #efe8da; color: #4a3519; border: 1px solid #e4dccd; border-radius: 10px;">
            <i class="bi bi-box-seam me-1"></i> Ke Stok Peralatan
        </a>
        <a href="{{ route('kategori.create') }}" class="btn btn-sm text-white px-3 py-2 fw-semibold shadow-xs" style="background-color: #4a3519; border-radius: 10px;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="background-color: #fffdf9; border: 1px solid #e4dccd !important; border-radius: 14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background-color: #fbf8f3; border-bottom: 1px solid #e4dccd;">
                <tr class="text-uppercase" style="font-size: 11px; letter-spacing: 0.05em; color: #7a7064;">
                    <th class="ps-4 py-3" style="width: 60px;">#</th>
                    <th class="py-3">Nama Kategori</th>
                    <th class="py-3">Deskripsi</th>
                    <th class="py-3">Jumlah Alat</th>
                    <th class="pe-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kategori as $k)
                <tr style="border-bottom: 1px solid #f0ebe1;">
                    <td class="ps-4 py-3" style="color: #7a7064;">{{ $kategori->firstItem() + $loop->index }}</td>
                    <td class="fw-semibold" style="color: #1f1b16;">{{ $k->nama_kategori }}</td>
                    <td style="color: #595147;">{{ $k->deskripsi ?? '-' }}</td>
                    <td><span class="badge fw-semibold" style="background-color: #efe8da; color: #4a3519;">{{ $k->peralatan_count }} Item</span></td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('kategori.edit', $k) }}" class="btn btn-sm px-2.5" style="background-color: #fbf8f3; border: 1px solid #e4dccd; color: #4a3519; border-radius: 8px;">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('kategori.destroy', $k) }}" method="POST" class="d-inline form-hapus">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger px-2.5 btn-konfirmasi-hapus" data-nama="{{ $k->nama_kategori }}" style="border-radius: 8px;">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5" style="color: #7a7064;">Belum ada kategori peralatan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $kategori->links('pagination::bootstrap-5') }}</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-konfirmasi-hapus').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        const nama = this.dataset.nama;
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Kategori "${nama}" akan dihapus.`,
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