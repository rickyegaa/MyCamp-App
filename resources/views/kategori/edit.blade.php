@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('breadcrumb')
    <span>Admin</span>
    <span>/</span>
    <a href="{{ route('kategori.index') }}" class="hover:underline">Kategori Alat</a>
    <span>/</span>
    <span class="font-semibold text-[#1f1b16]">Edit Kategori</span>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1" style="color: #1f1b16;">Edit Kategori — {{ $kategori->nama_kategori }}</h1>
    <p class="small mb-0" style="color: #6e655c;">Perbarui nama atau deskripsi kategori peralatan.</p>
</div>

<div class="card border-0 shadow-sm" style="background-color: #fffdf9; border: 1px solid #e4dccd !important; border-radius: 14px; max-width: 640px;">
    <div class="card-body p-4">
        <form action="{{ route('kategori.update', $kategori) }}" method="POST">
            @csrf @method('PUT')
            @include('kategori._form')
        </form>
    </div>
</div>
@endsection