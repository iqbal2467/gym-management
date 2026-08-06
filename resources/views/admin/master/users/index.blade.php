@extends('layouts.admin')
@section('title', 'Master User — GYM FIT')
@section('page-title', 'Master User')
@section('breadcrumb')<li class="breadcrumb-item">Pengaturan</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.master.users.create') }}" class="btn btn-danger">
      <i class="bi bi-person-plus-fill me-1"></i> Tambah User Baru
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0" id="tblUsers">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Role</th>
          <th>Cabang</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $i => $user)
        <tr>
          <td class="text-muted" style="font-size:0.8rem;">{{ $i + 1 }}</td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                   style="width:36px;height:36px;font-size:0.85rem;background:#e8312b;flex-shrink:0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
              </div>
              <div>
                <div class="fw-semibold" style="font-size:0.9rem;">{{ $user->name }}</div>
                @if($user->id === auth()->id())
                  <small class="text-muted">(Anda)</small>
                @endif
              </div>
            </div>
          </td>
          <td style="font-size:0.875rem;">{{ $user->email }}</td>
          <td>
            @foreach($user->roles as $role)
              <span class="badge rounded-pill me-1 mb-1" style="background:{{ $role->color }};font-size:0.75rem;">
                {{ $role->display_name }}
              </span>
            @endforeach
          </td>
          <td style="font-size:0.875rem;">{{ $user->branch?->name ?? '—' }}</td>
          <td>
            @if($user->is_active)
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.master.users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>
            @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('admin.master.users.destroy', $user) }}" class="d-inline"
                  onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></button>
            </form>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/datatables.net@2.2.2/js/dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.2.2/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.2.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  $('#tblUsers').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' } });
</script>
@endpush
