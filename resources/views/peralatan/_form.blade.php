<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label small fw-semibold" style="color: #362611;">Kode Alat</label>
        <input type="text" name="kode_alat" maxlength="20"
               class="form-control @error('kode_alat') is-invalid @enderror"
               style="border-color: #e4dccd;"
               placeholder="Contoh: ALT-004"
               value="{{ old('kode_alat', $peralatan->kode_alat ?? '') }}" required>
        @error('kode_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label small fw-semibold" style="color: #362611;">Kategori Peralatan</label>
        <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" style="border-color: #e4dccd;" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id_kategori }}" @selected(old('kategori_id', $peralatan->kategori_id ?? '') == $k->id_kategori)>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label small fw-semibold" style="color: #362611;">Nama Peralatan</label>
        <input type="text" name="nama_alat" maxlength="100"
               class="form-control @error('nama_alat') is-invalid @enderror"
               style="border-color: #e4dccd;"
               placeholder="Contoh: Tenda Dome Kapasitas 4 Orang"
               value="{{ old('nama_alat', $peralatan->nama_alat ?? '') }}" required>
        @error('nama_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold" style="color: #362611;">Harga Sewa / Hari (Rp)</label>
        <input type="number" name="harga_sewa_per_hari" min="0" step="500"
               class="form-control @error('harga_sewa_per_hari') is-invalid @enderror"
               style="border-color: #e4dccd;"
               value="{{ old('harga_sewa_per_hari', isset($peralatan) ? (int) $peralatan->harga_sewa_per_hari : '') }}" required>
        @error('harga_sewa_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold" style="color: #362611;">Stok Total</label>
        <input type="number" name="stok_total" min="0"
               class="form-control @error('stok_total') is-invalid @enderror"
               style="border-color: #e4dccd;"
               value="{{ old('stok_total', $peralatan->stok_total ?? 1) }}" required>
        @error('stok_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold" style="color: #362611;">Stok Tersedia</label>
        <input type="number" name="stok_tersedia" min="0"
               class="form-control @error('stok_tersedia') is-invalid @enderror"
               style="border-color: #e4dccd;"
               value="{{ old('stok_tersedia', $peralatan->stok_tersedia ?? 1) }}" required>
        @error('stok_tersedia') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold" style="color: #362611;">Status Kondisi</label>
        <select name="status_kondisi" class="form-select @error('status_kondisi') is-invalid @enderror" style="border-color: #e4dccd;" required>
            <option value="baik" @selected(old('status_kondisi', $peralatan->status_kondisi ?? 'baik') === 'baik')>Baik</option>
            <option value="perlu_perbaikan" @selected(old('status_kondisi', $peralatan->status_kondisi ?? '') === 'perlu_perbaikan')>Perlu Perbaikan</option>
        </select>
        @error('status_kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label small fw-semibold" style="color: #362611;">Foto Peralatan (Opsional)</label>
        <input type="file" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror" style="border-color: #e4dccd;">
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if (!empty($peralatan->foto))
            <div class="mt-2 d-flex align-items-center gap-2">
                <img src="{{ asset('storage/'.$peralatan->foto) }}" alt="Preview" width="56" height="56" class="rounded-3 object-fit-cover border" style="border-color: #e4dccd !important;">
                <span class="small" style="color: #7a7064;">Foto saat ini (biarkan kosong jika tidak ingin mengganti)</span>
            </div>
        @endif
    </div>
</div>

<div class="d-flex gap-2 mt-4 pt-3" style="border-top: 1px solid #f0ebe1;">
    <a href="{{ route('peralatan.index') }}" class="btn btn-sm px-3 py-2 fw-semibold" style="background-color: #efe8da; color: #4a3519; border-radius: 9px;">Batal</a>
    <button type="submit" class="btn btn-sm text-white px-4 py-2 fw-semibold" style="background-color: #4a3519; border-radius: 9px;">Simpan Peralatan</button>
</div>