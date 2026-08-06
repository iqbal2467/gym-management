<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $user?->name) }}" placeholder="Nama lengkap pengguna">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
      value="{{ old('email', $user?->email) }}" placeholder="email@contoh.com">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">
      Password {{ $user ? '(Kosongkan jika tidak ingin mengubah)' : '' }} <span class="text-danger">*</span>
    </label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
      placeholder="{{ $user ? 'Isi untuk ganti password' : 'Minimal 8 karakter' }}">
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Role <span class="text-danger">*</span> (Boleh lebih dari satu)</label>
    <select name="role_ids[]" id="roleSelect" class="form-select @error('role_ids') is-invalid @enderror" multiple>
      @foreach($roles as $role)
      <option value="{{ $role->id }}"
        {{ in_array($role->id, old('role_ids', $userRoleIds ?? [])) ? 'selected' : '' }}>
        {{ $role->display_name }}
      </option>
      @endforeach
    </select>
    @error('role_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Cabang</label>
    <select name="branch_id" class="form-select">
      <option value="">— Semua Cabang —</option>
      @foreach($branches as $branch)
      <option value="{{ $branch->id }}"
        {{ old('branch_id', $user?->branch_id) == $branch->id ? 'selected' : '' }}>
        {{ $branch->name }}
      </option>
      @endforeach
    </select>
  </div>
</div>

<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" name="is_active" id="userIsActive" value="1"
    {{ old('is_active', $user?->is_active ?? true) ? 'checked' : '' }}>
  <label class="form-check-label fw-semibold" for="userIsActive">Pengguna Aktif</label>
</div>

@push('scripts')
<script>
$(function() {
  $('#roleSelect').select2({
    placeholder: 'Pilih satu atau lebih role...',
    allowClear: true,
    width: '100%',
    templateResult: function(state) {
      if (!state.id) return state.text;
      return $('<span>' + state.text + '</span>');
    }
  });
});
</script>
@endpush
