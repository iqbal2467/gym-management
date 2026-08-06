<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Nama (Kode) <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $menu?->name) }}" placeholder="Contoh: dashboard, master_role">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Display Name <span class="text-danger">*</span></label>
    <input type="text" name="display_name" class="form-control @error('display_name') is-invalid @enderror"
      value="{{ old('display_name', $menu?->display_name) }}" placeholder="Contoh: Dashboard, Master Role">
    @error('display_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Icon (Bootstrap Icon class)</label>
    <div class="input-group">
      <span class="input-group-text" id="iconPreview"><i class="bi {{ old('icon', $menu?->icon ?? 'bi-circle') }}"></i></span>
      <input type="text" name="icon" id="iconInput" class="form-control"
        value="{{ old('icon', $menu?->icon) }}" placeholder="Contoh: bi-speedometer2, bi-people">
    </div>
    <div class="form-text">Lihat daftar icon: <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></div>
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Route (Named Route Laravel)</label>
    <input type="text" name="route" class="form-control"
      value="{{ old('route', $menu?->route) }}" placeholder="Contoh: admin.dashboard, admin.master.roles.index">
    <div class="form-text">Kosongkan jika menu ini hanya sebagai header/grup submenu.</div>
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Menu Induk (Parent)</label>
    <select name="parent_id" class="form-select">
      <option value="">— Tidak ada (menu utama) —</option>
      @foreach($parentMenus as $parent)
      <option value="{{ $parent->id }}" {{ old('parent_id', $menu?->parent_id) == $parent->id ? 'selected' : '' }}>
        {{ $parent->display_name }}
      </option>
      @endforeach
    </select>
    <div class="form-text">Pilih menu induk jika ini adalah submenu.</div>
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Sort Order (Urutan)</label>
    <input type="number" name="sort_order" class="form-control"
      value="{{ old('sort_order', $menu?->sort_order ?? 0) }}" min="0">
    <div class="form-text">Angka lebih kecil = tampil lebih atas. Bisa diubah via tombol ↑↓ di halaman daftar.</div>
  </div>
</div>

<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" name="is_active" id="menuIsActive" value="1"
    {{ old('is_active', $menu?->is_active ?? true) ? 'checked' : '' }}>
  <label class="form-check-label fw-semibold" for="menuIsActive">Menu Aktif (ditampilkan di sidebar)</label>
</div>

<script>
document.getElementById('iconInput').addEventListener('input', function() {
  const preview = document.getElementById('iconPreview').querySelector('i');
  preview.className = 'bi ' + this.value;
});
</script>
