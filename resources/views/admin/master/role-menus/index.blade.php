@extends('layouts.admin')
@section('title', 'Hak Akses Menu — GYM FIT')
@section('page-title', 'Hak Akses Menu per Role')
@section('breadcrumb')<li class="breadcrumb-item">Pengaturan</li>@endsection

@section('content')
<div class="row g-4">
  @foreach($roles as $role)
  <div class="col-md-6 col-lg-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header border-0 py-3" style="background:{{ $role->color }}15;border-left:4px solid {{ $role->color }} !important;">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <span class="badge rounded-pill px-3" style="background:{{ $role->color }};font-size:0.8rem;">
              {{ $role->display_name }}
            </span>
            <small class="text-muted d-block mt-1" style="font-size:0.75rem;">{{ $role->menus()->count() }} menu</small>
          </div>
          <a href="{{ route('admin.master.role-menus.edit', $role) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-pencil-fill me-1"></i> Atur Akses
          </a>
        </div>
      </div>
      <div class="card-body py-3" style="max-height:260px;overflow-y:auto;">
        @php $assignedMenus = $role->menus()->orderBy('sort_order')->get(); @endphp
        @if($assignedMenus->isEmpty())
          <p class="text-muted mb-0" style="font-size:0.85rem;"><em>Belum ada menu yang ditetapkan.</em></p>
        @else
          @foreach($assignedMenus as $m)
          <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi {{ $m->icon ?? 'bi-circle' }}" style="font-size:0.85rem;color:{{ $role->color }};width:16px;"></i>
            <span style="font-size:0.85rem;">{{ $m->display_name }}</span>
            @if($m->parent_id)<span class="badge bg-light text-muted border ms-1" style="font-size:0.65rem;">sub</span>@endif
          </div>
          @endforeach
        @endif
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
