@extends('layouts.admin')
@section('title', 'Master Paket Membership — GYM FIT')
@section('page-title', 'Master Paket Membership')
@section('breadcrumb')<li class="breadcrumb-item">Pengaturan</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.master.packages.create') }}" class="btn btn-danger">
      <i class="bi bi-plus-lg me-1"></i> Tambah Paket Baru
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0" id="tblPackages">
      <thead class="table-light">
        <tr>
          <th style="width: 80px;">Urutan</th>
          <th>Nama Paket</th>
          <th>Harga</th>
          <th>Masa Aktif</th>
          <th>Hak Akses</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($packages as $package)
        <tr>
          <td class="text-center font-monospace fw-semibold text-muted">{{ $package->sort_order }}</td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <span class="rounded-circle" style="width:16px; height:16px; background-color:{{ $package->badge_color ?? '#e8312b' }}; border: 1px solid rgba(0,0,0,0.15);"></span>
              <div>
                <div class="fw-bold" style="font-size:0.95rem;">{{ $package->name }}</div>
                <small class="text-muted text-truncate d-block" style="max-width:260px;">{{ $package->description ?? '—' }}</small>
              </div>
            </div>
          </td>
          <td>
            <div class="fw-semibold text-dark">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
          </td>
          <td>
            <div class="fw-medium">{{ $package->duration_days }} Hari</div>
            <small class="text-muted" style="font-size:0.75rem;">
              (~{{ round($package->duration_days / 30, 1) }} bulan)
            </small>
          </td>
          <td>
            <div class="d-flex flex-column gap-1">
              @if($package->access_class)
                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.7rem; width:fit-content;">
                  <i class="bi bi-calendar-check me-1"></i> Akses Kelas
                </span>
              @else
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.7rem; width:fit-content;">
                  <i class="bi bi-calendar-x me-1"></i> Tanpa Kelas
                </span>
              @endif

              @if($package->access_all_facilities)
                <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size:0.7rem; width:fit-content;">
                  <i class="bi bi-shield-check me-1"></i> Semua Fasilitas
                </span>
              @else
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.7rem; width:fit-content;">
                  <i class="bi bi-slash-circle me-1"></i> Fasilitas Terbatas
                </span>
              @endif
            </div>
          </td>
          <td>
            @if($package->is_active)
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.master.packages.edit', $package) }}" class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>
            @if($package->memberMemberships()->count() === 0)
            <form method="POST" action="{{ route('admin.master.packages.destroy', $package) }}" class="d-inline"
                  onsubmit="return confirm('Hapus paket {{ $package->name }}?')">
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
  $('#tblPackages').DataTable({
    language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' },
    order: [[ 0, 'asc' ]] // Urutkan berdasarkan sort_order terkecil
  });
</script>
@endpush
