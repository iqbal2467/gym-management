<div class="mb-3">
  <label class="form-label fw-semibold">Nama Cabang <span class="text-danger">*</span></label>
  <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
    value="{{ old('name', $branch?->name) }}"
    placeholder="Contoh: Cabang Sudirman, Studio Bima" required>
  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Nama Manajer</label>
    <input type="text" name="manager_name" class="form-control @error('manager_name') is-invalid @enderror"
      value="{{ old('manager_name', $branch?->manager_name) }}"
      placeholder="Nama penanggung jawab cabang">
    @error('manager_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">No. Telepon</label>
    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
      value="{{ old('phone', $branch?->phone) }}"
      placeholder="Contoh: 021-1234567, 0812...">
    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">Alamat Lengkap</label>
  <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"
    placeholder="Tulis alamat fisik cabang...">{{ old('address', $branch?->address) }}</textarea>
  @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" name="is_active" id="isBranchActive" value="1"
    {{ old('is_active', $branch?->is_active ?? true) ? 'checked' : '' }}>
  <label class="form-check-label fw-semibold" for="isBranchActive">Cabang Aktif (Dapat digunakan untuk relasi data)</label>
</div>
