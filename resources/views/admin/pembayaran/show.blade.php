@extends('layouts.admin')
@section('title', 'Invoice ' . $payment->invoice_number . ' — GYM FIT')
@section('page-title', 'Detail Invoice')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.pembayaran.index') }}">Pembayaran</a></li>
@endsection

@section('content')
<!-- Print Styles (Menghilangkan komponen non-invoice saat dicetak) -->
<style>
@media print {
  body * { visibility: hidden; background: #fff !important; color: #000 !important; }
  #printableInvoice, #printableInvoice * { visibility: visible; }
  #printableInvoice { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; padding: 0 !important; }
  .no-print { display: none !important; }
}
</style>

<div class="row justify-content-center">
  <div class="col-lg-9">
    
    <!-- Action Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
      <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
      </a>
      <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-danger">
          <i class="bi bi-printer-fill me-1"></i> Cetak Struk / Invoice
        </button>
        @if($payment->status === 'lunas')
        <form method="POST" action="{{ route('admin.pembayaran.destroy', $payment) }}"
              onsubmit="return confirm('Batalkan transaksi ini? Tindakan ini akan menonaktifkan paket membership terkait.')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-outline-danger">
            <i class="bi bi-x-circle-fill me-1"></i> Batalkan Transaksi
          </button>
        </form>
        @endif
      </div>
    </div>

    <!-- Premium Invoice Card -->
    <div class="card border-0 shadow-sm p-4 md:p-5" id="printableInvoice" style="border-radius: 16px;">
      
      <!-- Invoice Header: Logo & Metadata -->
      <div class="row align-items-center border-bottom pb-4 mb-4 g-3">
        <div class="col-sm-6 text-center text-sm-start">
          <div class="d-flex align-items-center justify-content-center justify-content-sm-start gap-2 mb-2">
            <!-- Embedding SVG logo directly for high quality printing -->
            <img src="{{ asset('images/logo.svg') }}" alt="Logo" style="width: 42px; height: 42px; border-radius: 8px;">
            <span class="fs-4 fw-bold text-dark" style="font-family:'Outfit', sans-serif;">GYM <span style="color:#e8312b;">FIT</span></span>
          </div>
          <p class="text-muted mb-0 small" style="line-height:1.4;">
            {{ $payment->member?->branch?->address ?? 'Sudirman Tower Lt. 5, Jakarta Selatan' }}<br>
            No. Telp: {{ $payment->member?->branch?->phone ?? '021-5556789' }}
          </p>
        </div>
        <div class="col-sm-6 text-center text-sm-end">
          <h4 class="fw-bold text-dark mb-1">INVOICE</h4>
          <div class="font-monospace text-muted mb-1" style="font-size:0.95rem;">{{ $payment->invoice_number }}</div>
          <div class="small text-muted">Tanggal: {{ $payment->created_at->format('d M Y H:i') }}</div>
          <div class="mt-2">
            @if($payment->status === 'lunas')
              <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 text-uppercase" style="font-size: 0.75rem;">Lunas</span>
            @else
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1.5 text-uppercase" style="font-size: 0.75rem;">Dibatalkan</span>
            @endif
          </div>
        </div>
      </div>

      <!-- Invoice Details: Bill To & Paid To -->
      <div class="row mb-4 g-3">
        <div class="col-sm-6">
          <div class="text-muted text-uppercase tracking-wider small mb-1" style="font-size: 0.65rem; font-weight:700;">DITAGIHKAN KEPADA:</div>
          <div class="fw-bold text-dark" style="font-size: 1.05rem;">{{ $payment->member?->name ?? '—' }}</div>
          <div class="font-monospace text-muted small mb-1">{{ $payment->member?->member_code ?? '—' }}</div>
          <div class="text-muted small">No. HP: {{ $payment->member?->phone ?? '—' }}</div>
          <div class="text-muted small">Email: {{ $payment->member?->email ?? '—' }}</div>
        </div>
        <div class="col-sm-6 text-sm-end">
          <div class="text-muted text-uppercase tracking-wider small mb-1" style="font-size: 0.65rem; font-weight:700;">DETAIL PEMBAYARAN:</div>
          <div class="text-muted small">Metode: <strong class="text-dark text-uppercase">{{ str_replace('_', ' ', $payment->payment_method) }}</strong></div>
          <div class="text-muted small">Kasir: <strong class="text-dark">{{ $payment->processor?->name ?? 'System' }}</strong></div>
          <div class="text-muted small">Cabang: <strong class="text-dark">{{ $payment->member?->branch?->name ?? '—' }}</strong></div>
        </div>
      </div>

      <!-- Invoice Line Items Table -->
      <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>Deskripsi Item</th>
              <th class="text-center" style="width: 100px;">Kuantitas</th>
              <th class="text-end" style="width: 150px;">Harga Satuan</th>
              <th class="text-end" style="width: 150px;">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($payment->items as $item)
            <tr>
              <td>
                <div class="fw-bold text-dark">{{ $item->description }}</div>
                <small class="text-muted">Pembayaran Paket Keanggotaan Gym</small>
              </td>
              <td class="text-center font-monospace">{{ $item->quantity }}</td>
              <td class="text-end font-monospace">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
              <td class="text-end font-monospace fw-semibold text-dark">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Invoice Total Computations -->
      <div class="row justify-content-end mb-4">
        <div class="col-md-5">
          <table class="table table-sm table-borderless mb-0 align-middle">
            <tbody>
              <tr>
                <td class="text-muted">Subtotal:</td>
                <td class="text-end font-monospace text-dark">Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</td>
              </tr>
              <tr>
                <td class="text-muted">Diskon:</td>
                <td class="text-end font-monospace text-success">- Rp {{ number_format($payment->discount, 0, ',', '.') }}</td>
              </tr>
              <tr class="border-bottom">
                <td class="text-muted">Pajak / Biaya Tambahan:</td>
                <td class="text-end font-monospace text-dark">+ Rp {{ number_format($payment->tax, 0, ',', '.') }}</td>
              </tr>
              <tr>
                <td class="fw-bold text-dark fs-5">Total Pembayaran:</td>
                <td class="text-end font-monospace fw-bold text-danger fs-5">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Footer / Note -->
      <div class="border-top pt-4 text-center">
        <h6 class="fw-bold text-dark mb-1">Terima Kasih Atas Pembayaran Anda!</h6>
        <p class="text-muted small mb-0">Harap simpan bukti pembayaran ini sebagai tanda bukti membership yang sah di GYM FIT.</p>
      </div>

    </div>
  </div>
</div>
@endsection
