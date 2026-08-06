<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $member?->name) }}" placeholder="Nama lengkap anggota" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
      value="{{ old('email', $member?->email) }}" placeholder="email@contoh.com">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">No. Telepon/WhatsApp</label>
    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
      value="{{ old('phone', $member?->phone) }}" placeholder="Contoh: 0812345678">
    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Jenis Kelamin</label>
    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
      <option value="">— Pilih Jenis Kelamin —</option>
      <option value="laki-laki" {{ old('gender', $member?->gender) === 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
      <option value="perempuan" {{ old('gender', $member?->gender) === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
    </select>
    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Tanggal Lahir</label>
    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror"
      value="{{ old('date_of_birth', $member?->date_of_birth?->format('Y-m-d')) }}">
    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Tanggal Bergabung <span class="text-danger">*</span></label>
    <input type="date" name="joined_at" class="form-control @error('joined_at') is-invalid @enderror"
      value="{{ old('joined_at', $member?->joined_at?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
    @error('joined_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Cabang Terdaftar <span class="text-danger">*</span></label>
    <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
      <option value="">— Pilih Cabang —</option>
      @foreach($branches as $branch)
      <option value="{{ $branch->id }}" {{ old('branch_id', $member?->branch_id) == $branch->id ? 'selected' : '' }}>
        {{ $branch->name }}
      </option>
      @endforeach
    </select>
    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Status Anggota <span class="text-danger">*</span></label>
    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
      <option value="aktif" {{ old('status', $member?->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
      <option value="pending" {{ old('status', $member?->status) === 'pending' ? 'selected' : '' }}>Pending</option>
      <option value="nonaktif" {{ old('status', $member?->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
    </select>
    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">Alamat Lengkap</label>
  <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"
    placeholder="Tulis alamat rumah anggota...">{{ old('address', $member?->address) }}</textarea>
  @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
