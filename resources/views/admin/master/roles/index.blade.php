@extends('layouts.admin')
@section('title', 'Master Role — GYM FIT')
@section('page-title', 'Master Role')
@section('breadcrumb')<li class="breadcrumb-item">Pengaturan</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.master.roles.create') }}" class="btn btn-danger">
      <i class="bi bi-plus-lg me-1"></i> Tambah Role Baru
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0" id="tblRoles">
      <thead class="table-light">
        <tr>
          <th style="width:50px">#</th>
          <th>Nama Role</th>
          <th>Display Name</th>
          <th>Deskripsi</th>
          <th>Pengguna</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($roles as $i => $role)
        <tr>
          <td class="text-muted" style="font-size:0.8rem;">{{ $i + 1 }}</td>
          <td><code style="font-size:0.8rem;">{{ $role->name }}</code></td>
          <td>
            <span class="badge rounded-pill px-3 py-2" style="background:{{ $role->color }};font-size:0.8rem;">
              {{ $role->display_name }}
            </span>
          </td>
          <td style="font-size:0.875rem;color:#666;">{{ $role->description ?? '—' }}</td>
          <td>
            <span class="badge bg-secondary">{{ $role->users()->count() }} user</span>
          </td>
          <td>
            @if($role->is_active)
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.master.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>
            @if($role->users()->count() === 0)
            <form method="POST" action="{{ route('admin.master.roles.destroy', $role) }}" class="d-inline"
                  onsubmit="return confirm('Hapus role {{ $role->display_name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash-fill"></i>
              </button>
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
  $('#tblRoles').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' } });
</script>
@endpush
