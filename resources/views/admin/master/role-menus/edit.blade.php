@extends('layouts.admin')
@section('title', 'Edit Hak Akses: ' . $role->display_name)
@section('page-title', 'Edit Hak Akses: ' . $role->display_name)
@section('breadcrumb')
  <li class="breadcrumb-item">Pengaturan</li>
  <li class="breadcrumb-item"><a href="{{ route('admin.master.role-menus.index') }}">Hak Akses</a></li>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.master.role-menus.update', $role) }}">
  @csrf @method('PUT')

  <div class="row">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-0 py-3 d-flex align-items-center gap-3">
          <span class="badge rounded-pill px-3 py-2" style="background:{{ $role->color }};font-size:0.85rem;">
            {{ $role->display_name }}
          </span>
          <div>
            <strong>Pilih Menu yang Dapat Diakses</strong>
            <p class="mb-0 text-muted" style="font-size:0.8rem;">Centang menu yang ingin diberikan akses untuk role ini.</p>
          </div>
        </div>
        <div class="card-body">
          {{-- Check All --}}
          <div class="mb-3 pb-2 border-bottom">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="checkAll">
              <label class="form-check-label fw-semibold" for="checkAll">
                <i class="bi bi-check2-all me-1 text-danger"></i> Centang Semua / Hapus Semua
              </label>
            </div>
          </div>

          @foreach($allMenus as $menu)
          <div class="mb-3">
            {{-- Menu Induk --}}
            <div class="form-check">
              <input class="form-check-input menu-checkbox parent-checkbox"
                     type="checkbox"
                     name="menu_ids[]"
                     id="menu_{{ $menu->id }}"
                     value="{{ $menu->id }}"
                     data-parent-id="{{ $menu->id }}"
                     {{ in_array($menu->id, $assignedMenuIds) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="menu_{{ $menu->id }}">
                <i class="bi {{ $menu->icon ?? 'bi-circle' }} me-1" style="color:{{ $role->color }};"></i>
                {{ $menu->display_name }}
              </label>
            </div>

            {{-- Submenu --}}
            @if($menu->children->isNotEmpty())
            <div class="ps-4 mt-1 border-start border-2 ms-2" style="border-color:{{ $role->color }}50 !important;">
              @foreach($menu->children as $child)
              <div class="form-check mt-1">
                <input class="form-check-input menu-checkbox child-checkbox"
                       type="checkbox"
                       name="menu_ids[]"
                       id="menu_{{ $child->id }}"
                       value="{{ $child->id }}"
                       data-parent="{{ $menu->id }}"
                       {{ in_array($child->id, $assignedMenuIds) ? 'checked' : '' }}>
                <label class="form-check-label" for="menu_{{ $child->id }}" style="font-size:0.9rem;">
                  <i class="bi {{ $child->icon ?? 'bi-dot' }} me-1 text-muted"></i>
                  {{ $child->display_name }}
                </label>
              </div>
              @endforeach
            </div>
            @endif
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm position-sticky" style="top:80px;">
        <div class="card-body p-4">
          <h6 class="fw-bold mb-3">Ringkasan</h6>
          <p class="text-muted" style="font-size:0.85rem;">
            Menu yang dicentang akan ditampilkan di sidebar untuk pengguna dengan role
            <strong>{{ $role->display_name }}</strong>.
          </p>
          <div class="mb-3 p-3 rounded" style="background:{{ $role->color }}10;">
            <div class="fw-semibold mb-1" style="color:{{ $role->color }};">
              <i class="bi bi-shield-check me-1"></i> {{ $role->display_name }}
            </div>
            <div id="selectedCount" class="text-muted" style="font-size:0.85rem;">
              {{ count($assignedMenuIds) }} menu dipilih
            </div>
          </div>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-danger">
              <i class="bi bi-save me-1"></i> Simpan Hak Akses
            </button>
            <a href="{{ route('admin.master.role-menus.index') }}" class="btn btn-outline-secondary">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
$(function () {
  // Update jumlah menu yang dipilih
  function updateCount() {
    const count = $('.menu-checkbox:checked').length;
    $('#selectedCount').text(count + ' menu dipilih');
  }

  // Check All toggle
  $('#checkAll').on('change', function () {
    $('.menu-checkbox').prop('checked', this.checked);
    updateCount();
  });

  // Saat parent di-centang, centang semua anaknya
  $('.parent-checkbox').on('change', function () {
    const parentId = $(this).data('parent-id');
    $(`.child-checkbox[data-parent="${parentId}"]`).prop('checked', this.checked);
    updateCount();
  });

  // Saat semua anak di-centang, otomatis centang parent
  $('.child-checkbox').on('change', function () {
    const parentId = $(this).data('parent');
    const allChildren = $(`.child-checkbox[data-parent="${parentId}"]`);
    const checkedChildren = allChildren.filter(':checked');
    $(`#menu_${parentId}`).prop('checked', allChildren.length === checkedChildren.length);
    updateCount();
  });

  $('.menu-checkbox').on('change', updateCount);
  updateCount();
});
</script>
@endpush
