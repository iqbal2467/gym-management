<div class="mb-3">
  <label class="form-label fw-semibold">Nama Role (Slug) <span class="text-danger">*</span></label>
  <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
    value="{{ old('name', $role?->name) }}"
    placeholder="Contoh: super_admin, customer"
    {{ $role ? 'readonly' : '' }}>
  <div class="form-text text-muted">Hanya huruf kecil dan underscore. Tidak dapat diubah setelah disimpan.</div>
  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">Display Name <span class="text-danger">*</span></label>
  <input type="text" name="display_name" class="form-control @error('display_name') is-invalid @enderror"
    value="{{ old('display_name', $role?->display_name) }}"
    placeholder="Contoh: Super Admin">
  @error('display_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">Deskripsi</label>
  <textarea name="description" class="form-control" rows="2"
    placeholder="Deskripsi singkat hak akses role ini...">{{ old('description', $role?->description) }}</textarea>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Warna Badge</label>
    <div class="input-group">
      <input type="color" name="color" class="form-control form-control-color"
        value="{{ old('color', $role?->color ?? '#6c757d') }}" style="width:50px;">
      <input type="text" id="colorHex" class="form-control"
        value="{{ old('color', $role?->color ?? '#6c757d') }}" readonly>
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Urutan (Sort Order)</label>
    <input type="number" name="sort_order" class="form-control"
      value="{{ old('sort_order', $role?->sort_order ?? 0) }}" min="0">
  </div>
</div>

<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
    {{ old('is_active', $role?->is_active ?? true) ? 'checked' : '' }}>
  <label class="form-check-label fw-semibold" for="isActive">Role Aktif</label>
</div>

<script>
document.querySelector('input[type="color"]').addEventListener('input', function() {
  document.getElementById('colorHex').value = this.value;
});
</script>
