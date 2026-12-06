<div class="mb-3">
    <label class="form-label small fw-semibold" style="color: #362611;">Nama Kategori</label>
    <input type="text" name="nama_kategori" maxlength="50"
           class="form-control @error('nama_kategori') is-invalid @enderror"
           style="border-color: #e4dccd;"
           value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" required>
    @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-4">
    <label class="form-label small fw-semibold" style="color: #362611;">Deskripsi</label>
    <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" style="border-color: #e4dccd;">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="d-flex gap-2">
    <a href="{{ route('kategori.index') }}" class="btn btn-sm px-3 py-2 fw-semibold" style="background-color: #efe8da; color: #4a3519; border-radius: 9px;">Batal</a>
    <button type="submit" class="btn btn-sm text-white px-4 py-2 fw-semibold" style="background-color: #4a3519; border-radius: 9px;">Simpan Kategori</button>
</div>