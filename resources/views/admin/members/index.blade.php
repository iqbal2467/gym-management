@extends('layouts.admin')
@section('title', 'Manajemen Member — GYM FIT')
@section('page-title', 'Manajemen Member')
@section('breadcrumb')<li class="breadcrumb-item active">Member</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.members.create') }}" class="btn btn-danger">
      <i class="bi bi-person-plus-fill me-1"></i> Daftar Member Baru
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0" id="tblMembers">
      <thead class="table-light">
        <tr>
          <th>Kode Member</th>
          <th>Nama</th>
          <th>Kontak</th>
          <th>Cabang</th>
          <th>Tgl Bergabung</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($members as $member)
        <tr>
          <td><span class="badge bg-dark px-2 py-1" style="font-family: monospace;">{{ $member->member_code }}</span></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                   style="width:36px;height:36px;font-size:0.85rem;background:#e8312b;flex-shrink:0;">
                {{ strtoupper(substr($member->name, 0, 1)) }}
              </div>
              <div class="fw-semibold">{{ $member->name }}</div>
            </div>
          </td>
          <td style="font-size:0.875rem;">
            <div><i class="bi bi-telephone text-muted me-1"></i>{{ $member->phone ?? '—' }}</div>
            <div class="text-muted" style="font-size:0.8rem;"><i class="bi bi-envelope text-muted me-1"></i>{{ $member->email ?? '—' }}</div>
          </td>
          <td>{{ $member->branch?->name ?? '—' }}</td>
          <td style="font-size:0.875rem;">{{ $member->joined_at->format('d M Y') }}</td>
          <td>
            @if($member->status === 'aktif')
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @elseif($member->status === 'pending')
              <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm btn-outline-info me-1" title="Detail Profil">
              <i class="bi bi-eye-fill"></i>
            </a>
            <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-sm btn-outline-primary me-1" title="Ubah Data">
              <i class="bi bi-pencil-fill"></i>
            </a>
            <form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="d-inline"
                  onsubmit="return confirm('Nonaktifkan member {{ $member->name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger" title="Nonaktifkan (Soft Delete)">
                <i class="bi bi-trash-fill"></i>
              </button>
            </form>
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
  $('#tblMembers').DataTable({
    language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' },
    order: [[ 0, 'desc' ]] // Tampilkan member terbaru di atas
  });
</script>
@endpush
