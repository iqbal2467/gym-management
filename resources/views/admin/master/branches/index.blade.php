@extends('layouts.admin')
@section('title', 'Master Cabang — GYM FIT')
@section('page-title', 'Master Cabang')
@section('breadcrumb')<li class="breadcrumb-item">Pengaturan</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.master.branches.create') }}" class="btn btn-danger">
      <i class="bi bi-plus-lg me-1"></i> Tambah Cabang Baru
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0" id="tblBranches">
      <thead class="table-light">
        <tr>
          <th style="width:50px">#</th>
          <th>Nama Cabang</th>
          <th>Manajer</th>
          <th>No. Telepon</th>
          <th>Alamat</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($branches as $i => $branch)
        <tr>
          <td class="text-muted" style="font-size:0.8rem;">{{ $i + 1 }}</td>
          <td>
            <div class="fw-semibold" style="font-size:0.95rem;">{{ $branch->name }}</div>
          </td>
          <td>{{ $branch->manager_name ?? '—' }}</td>
          <td><code style="font-size:0.85rem;">{{ $branch->phone ?? '—' }}</code></td>
          <td style="font-size:0.875rem; max-width: 250px;" class="text-truncate" title="{{ $branch->address }}">{{ $branch->address ?? '—' }}</td>
          <td>
            @if($branch->is_active)
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.master.branches.edit', $branch) }}" class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>
            @if($branch->users()->count() === 0 && $branch->members()->count() === 0)
            <form method="POST" action="{{ route('admin.master.branches.destroy', $branch) }}" class="d-inline"
                  onsubmit="return confirm('Hapus cabang {{ $branch->name }}?')">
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
  $('#tblBranches').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' } });
</script>
@endpush
