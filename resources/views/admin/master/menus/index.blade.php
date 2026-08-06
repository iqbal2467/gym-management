@extends('layouts.admin')
@section('title', 'Master Menu — GYM FIT')
@section('page-title', 'Master Menu')
@section('breadcrumb')<li class="breadcrumb-item">Pengaturan</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.master.menus.create') }}" class="btn btn-danger">
      <i class="bi bi-plus-lg me-1"></i> Tambah Menu Baru
    </a>
    <span class="text-muted ms-3" style="font-size:0.85rem;">
      <i class="bi bi-info-circle me-1"></i> Klik tombol <kbd>↑</kbd> / <kbd>↓</kbd> untuk mengubah urutan menu. Perubahan tersimpan otomatis.
    </span>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:100px">Urutan</th>
          <th>Menu</th>
          <th>Icon</th>
          <th>Route</th>
          <th>Parent</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="menuTableBody">
        @foreach($menus as $menu)
        {{-- Menu Induk --}}
        <tr class="table-light fw-semibold" data-id="{{ $menu->id }}" data-parent="0" data-order="{{ $menu->sort_order }}">
          <td>
            <div class="d-flex align-items-center gap-1">
              <button class="btn btn-sm btn-outline-secondary py-0 px-1 btn-move-up" data-id="{{ $menu->id }}" title="Naik">
                <i class="bi bi-chevron-up" style="font-size:0.75rem;"></i>
              </button>
              <button class="btn btn-sm btn-outline-secondary py-0 px-1 btn-move-down" data-id="{{ $menu->id }}" title="Turun">
                <i class="bi bi-chevron-down" style="font-size:0.75rem;"></i>
              </button>
              <span class="badge bg-secondary ms-1">{{ $menu->sort_order }}</span>
            </div>
          </td>
          <td>
            <i class="bi {{ $menu->icon ?? 'bi-circle' }} me-2 text-danger"></i>
            {{ $menu->display_name }}
          </td>
          <td><code style="font-size:0.78rem;">{{ $menu->icon ?? '—' }}</code></td>
          <td><code style="font-size:0.78rem;">{{ $menu->route ?? '—' }}</code></td>
          <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:0.7rem;">INDUK</span></td>
          <td>
            @if($menu->is_active)
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.master.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>
            <form method="POST" action="{{ route('admin.master.menus.destroy', $menu) }}" class="d-inline"
                  onsubmit="return confirm('Hapus menu {{ $menu->display_name }}? Submenu juga akan terhapus.')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></button>
            </form>
          </td>
        </tr>

        {{-- Submenu --}}
        @foreach($menu->children as $child)
        <tr data-id="{{ $child->id }}" data-parent="{{ $menu->id }}" data-order="{{ $child->sort_order }}">
          <td>
            <div class="d-flex align-items-center gap-1 ps-3">
              <button class="btn btn-sm btn-outline-secondary py-0 px-1 btn-move-child-up" data-id="{{ $child->id }}" data-parent="{{ $menu->id }}" title="Naik">
                <i class="bi bi-chevron-up" style="font-size:0.75rem;"></i>
              </button>
              <button class="btn btn-sm btn-outline-secondary py-0 px-1 btn-move-child-down" data-id="{{ $child->id }}" data-parent="{{ $menu->id }}" title="Turun">
                <i class="bi bi-chevron-down" style="font-size:0.75rem;"></i>
              </button>
              <span class="badge bg-light text-secondary ms-1">{{ $child->sort_order }}</span>
            </div>
          </td>
          <td class="ps-4 text-muted" style="font-size:0.875rem;">
            <i class="bi bi-arrow-return-right me-1 text-muted"></i>
            <i class="bi {{ $child->icon ?? 'bi-dot' }} me-1"></i>
            {{ $child->display_name }}
          </td>
          <td><code style="font-size:0.78rem;">{{ $child->icon ?? '—' }}</code></td>
          <td><code style="font-size:0.78rem;">{{ $child->route ?? '—' }}</code></td>
          <td><span class="text-muted" style="font-size:0.78rem;">{{ $menu->display_name }}</span></td>
          <td>
            @if($child->is_active)
              <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.master.menus.edit', $child) }}" class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>
            <form method="POST" action="{{ route('admin.master.menus.destroy', $child) }}" class="d-inline"
                  onsubmit="return confirm('Hapus submenu {{ $child->display_name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></button>
            </form>
          </td>
        </tr>
        @endforeach

        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  // ── Reorder Parent Menus ─────────────────────────────────────────────
  $(document).on('click', '.btn-move-up, .btn-move-down', function () {
    const btn  = $(this);
    const isUp = btn.hasClass('btn-move-up');
    const row  = btn.closest('tr');
    const id   = row.data('id');

    // Kumpulkan semua baris parent (data-parent=0)
    const parentRows = $('tr[data-parent="0"]');
    const index      = parentRows.index(row);

    if (isUp && index === 0) return;
    if (!isUp && index === parentRows.length - 1) return;

    // Swap posisi baris parent + semua anaknya
    const swapWith = isUp ? parentRows.eq(index - 1) : parentRows.eq(index + 1);
    const currentGroup = getRowGroup(row);
    const swapGroup    = getRowGroup(swapWith);

    if (isUp) {
      swapGroup.first().before(currentGroup);
    } else {
      currentGroup.last().after(swapGroup);
    }

    recalcAndSave(false);
  });

  // ── Reorder Child Menus ──────────────────────────────────────────────
  $(document).on('click', '.btn-move-child-up, .btn-move-child-down', function () {
    const btn      = $(this);
    const isUp     = btn.hasClass('btn-move-child-up');
    const row      = btn.closest('tr');
    const parentId = row.data('parent');

    const siblings = $(`tr[data-parent="${parentId}"]`);
    const index    = siblings.index(row);

    if (isUp && index === 0) return;
    if (!isUp && index === siblings.length - 1) return;

    const swapWith = isUp ? siblings.eq(index - 1) : siblings.eq(index + 1);

    if (isUp) {
      swapWith.before(row);
    } else {
      swapWith.after(row);
    }

    recalcAndSave(true);
  });

  function getRowGroup(parentRow) {
    const id       = parentRow.data('id');
    const children = $(`tr[data-parent="${id}"]`);
    return parentRow.add(children);
  }

  function recalcAndSave(childrenOnly) {
    const payload = [];

    // Recalc sort_order parent
    if (!childrenOnly) {
      $('tr[data-parent="0"]').each(function (i) {
        $(this).data('order', i + 1);
        $(this).find('.badge').last().text(i + 1);
        payload.push({ id: $(this).data('id'), sort_order: i + 1 });
      });
    }

    // Recalc sort_order children per parent group
    $('tr[data-parent="0"]').each(function () {
      const parentId = $(this).data('id');
      $(`tr[data-parent="${parentId}"]`).each(function (j) {
        $(this).data('order', j + 1);
        $(this).find('.badge').last().text(j + 1);
        payload.push({ id: $(this).data('id'), sort_order: j + 1 });
      });
    });

    // Kirim ke server
    $.ajax({
      url: '{{ route("admin.master.menus.reorder") }}',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({ menus: payload, _token: '{{ csrf_token() }}' }),
      success: function (res) {
        if (res.success) {
          showToast('success', '✓ Urutan menu berhasil disimpan');
        }
      },
      error: function () {
        showToast('error', 'Gagal menyimpan urutan. Coba lagi.');
      }
    });
  }
});
</script>
@endpush
