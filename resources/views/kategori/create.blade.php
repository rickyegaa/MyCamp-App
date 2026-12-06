@extends('layouts.app')
@section('title', 'Tambah Kategori')

@section('breadcrumb')
    <span>Admin</span>
    <span>/</span>
    <a href="{{ route('kategori.index') }}" class="hover:underline">Kategori Alat</a>
    <span>/</span>
    <span class="font-semibold text-[#1f1b16]">Tambah Kategori</span>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1" style="color: #1f1b16;">Tambah Kategori Baru</h1>
    <p class="small mb-0" style="color: #6e655c;">Buat kategori baru untuk pengelompokan peralatan outdoor.</p>
</div>

<div class="card border-0 shadow-sm" style="background-color: #fffdf9; border: 1px solid #e4dccd !important; border-radius: 14px; max-width: 640px;">
    <div class="card-body p-4">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            @include('kategori._form')
        </form>
    </div>
</div>
@endsection