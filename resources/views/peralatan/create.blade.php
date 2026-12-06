@extends('layouts.app')
@section('title', 'Tambah Peralatan')

@section('breadcrumb')
    <span>Admin</span>
    <span>/</span>
    <a href="{{ route('peralatan.index') }}" class="hover:underline">Stok Peralatan</a>
    <span>/</span>
    <span class="font-semibold text-[#1f1b16]">Tambah Alat</span>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1" style="color: #1f1b16;">Tambah Peralatan Outdoor</h1>
    <p class="small mb-0" style="color: #6e655c;">Masukkan detail perlengkapan baru ke dalam katalog rental MyCamp.</p>
</div>

<div class="card border-0 shadow-sm" style="background-color: #fffdf9; border: 1px solid #e4dccd !important; border-radius: 14px;">
    <div class="card-body p-4">
        <form action="{{ route('peralatan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('peralatan._form')
        </form>
    </div>
</div>
@endsection