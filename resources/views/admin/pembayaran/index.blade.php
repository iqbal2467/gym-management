@extends('layouts.admin')
@section('title', 'Riwayat Transaksi Pembayaran — GYM FIT')
@section('page-title', 'Kasir & Pembayaran')
@section('breadcrumb')<li class="breadcrumb-item active">Pembayaran</li>@endsection

@section('content')
<div class="row mb-3">
  <div class="col">
    <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-danger">
      <i class="bi bi-cart-plus-fill me-1"></i> Transaksi Baru
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0" id="tblPayments">
      <thead class="table-light">
        <tr>
          <th>No. Invoice</th>
          <th>Nama Member</th>
          <th>Metode</th>
          <th>Total Bayar</th>
          <th>Kasir</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($payments as $payment)
        <tr>
          <td>
            <a href="{{ route('admin.pembayaran.show', $payment) }}" class="font-monospace fw-bold text-danger">
              {{ $payment->invoice_number }}
            </a>
          </td>
          <td>
            <div class="fw-semibold">{{ $payment->member?->name ?? '—' }}</div>
            <small class="text-muted" style="font-size:0.75rem;">{{ $payment->member?->member_code ?? '—' }}</small>
          </td>
          <td>
            <span class="badge bg-light text-dark border text-uppercase" style="font-size:0.7rem;">
              {{ str_replace('_', ' ', $payment->payment_method) }}
            </span>
          </td>
          <td class="fw-bold text-dark">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</td>
          <td style="font-size:0.875rem;">{{ $payment->processor?->name ?? 'System' }}</td>
          <td style="font-size:0.875rem;">{{ $payment->created_at->format('d M Y H:i') }}</td>
          <td>
            @if($payment->status === 'lunas')
              <span class="badge bg-success-subtle text-success border border-success-subtle">Lunas</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Batal</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.pembayaran.show', $payment) }}" class="btn btn-sm btn-outline-info me-1" title="Lihat Invoice">
              <i class="bi bi-file-text-fill"></i>
            </a>
            @if($payment->status === 'lunas')
            <form method="POST" action="{{ route('admin.pembayaran.destroy', $payment) }}" class="d-inline"
                  onsubmit="return confirm('Batalkan transaksi {{ $payment->invoice_number }}? Ini akan menonaktifkan membership terkait.')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan Transaksi">
                <i class="bi bi-x-circle-fill"></i>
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
  $('#tblPayments').DataTable({
    language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' },
    order: [[ 5, 'desc' ]] // Tampilkan transaksi terbaru di atas
  });
</script>
@endpush
