<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Nama Paket <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $package?->name) }}" placeholder="Contoh: Paket 1 Bulan Reguler, Gold VIP" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Harga Paket (Rupiah) <span class="text-danger">*</span></label>
    <div class="input-group">
      <span class="input-group-text">Rp</span>
      <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
        value="{{ old('price', $package?->price ? (int)$package->price : null) }}" placeholder="Contoh: 250000" min="0" required>
      @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4 mb-3">
    <label class="form-label fw-semibold">Masa Aktif (Hari) <span class="text-danger">*</span></label>
    <input type="number" name="duration_days" class="form-control @error('duration_days') is-invalid @enderror"
      value="{{ old('duration_days', $package?->duration_days) }}" placeholder="Contoh: 30, 90, 365" min="1" required>
    @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label fw-semibold">Warna Lencana (Badge Color)</label>
    <div class="d-flex align-items-center gap-2">
      <input type="color" name="badge_color" class="form-control-color border rounded-circle"
        value="{{ old('badge_color', $package?->badge_color ?? '#e8312b') }}" title="Pilih warna penanda paket">
      <input type="text" id="colorHexText" class="form-control form-control-sm text-center"
        value="{{ old('badge_color', $package?->badge_color ?? '#e8312b') }}" readonly style="width: 100px; font-family: monospace;">
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label fw-semibold">Urutan Tampil (Sort Order)</label>
    <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
      value="{{ old('sort_order', $package?->sort_order ?? 0) }}" min="0">
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">Deskripsi / Detail Fasilitas</label>
  <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3"
    placeholder="Tulis apa saja kelebihan atau fasilitas yang didapatkan dari paket ini...">{{ old('description', $package?->description) }}</textarea>
  @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<hr class="my-4">

<h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-danger me-1"></i> Pengaturan Hak Akses & Status</h6>

<div class="row g-3">
  <div class="col-md-4">
    <div class="form-check form-switch p-3 border rounded shadow-sm bg-light h-100">
      <input class="form-check-input ms-0 me-2 float-start" type="checkbox" name="access_class" id="accessClass" value="1"
        {{ old('access_class', $package?->access_class ?? false) ? 'checked' : '' }}>
      <label class="form-check-label fw-semibold ms-1" for="accessClass">Bisa Ikut Kelas</label>
      <div class="form-text ms-1 mt-1" style="font-size:0.75rem;">Member diizinkan untuk booking kelas kebugaran.</div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-check form-switch p-3 border rounded shadow-sm bg-light h-100">
      <input class="form-check-input ms-0 me-2 float-start" type="checkbox" name="access_all_facilities" id="accessAllFacilities" value="1"
        {{ old('access_all_facilities', $package?->access_all_facilities ?? true) ? 'checked' : '' }}>
      <label class="form-check-label fw-semibold ms-1" for="accessAllFacilities">Akses Semua Fasilitas</label>
      <div class="form-text ms-1 mt-1" style="font-size:0.75rem;">Member diizinkan mengakses fasilitas gym cabang lengkap.</div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-check form-switch p-3 border rounded shadow-sm bg-light h-100">
      <input class="form-check-input ms-0 me-2 float-start" type="checkbox" name="is_active" id="isPackageActive" value="1"
        {{ old('is_active', $package?->is_active ?? true) ? 'checked' : '' }}>
      <label class="form-check-label fw-semibold ms-1" for="isPackageActive">Paket Aktif</label>
      <div class="form-text ms-1 mt-1" style="font-size:0.75rem;">Paket ini akan ditampilkan saat staf kasir melakukan transaksi.</div>
    </div>
  </div>
</div>

<script>
document.querySelector('input[name="badge_color"]').addEventListener('input', function() {
  document.getElementById('colorHexText').value = this.value;
});
</script>
