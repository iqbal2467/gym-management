@extends('layouts.admin')
@section('title', 'Transaksi Kasir Baru — GYM FIT')
@section('page-title', 'Transaksi Kasir Baru')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.pembayaran.index') }}">Pembayaran</a></li>
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0 py-3 bg-transparent">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-cart3 text-danger me-1"></i> Form Kasir Kas Keluar/Masuk</h6>
      </div>
      <div class="card-body px-4 pb-4 pt-0">
        <form method="POST" action="{{ route('admin.pembayaran.store') }}" id="paymentForm">
          @csrf

          <!-- Member Selection -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Member <span class="text-danger">*</span></label>
            <select name="member_id" id="memberSelect" class="form-select @error('member_id') is-invalid @enderror" required>
              <option value="">— Cari Member (Nama atau Kode) —</option>
              @foreach($members as $member)
              <option value="{{ $member->id }}" {{ (old('member_id') == $member->id || $selectedMemberId == $member->id) ? 'selected' : '' }}>
                {{ $member->name }} ({{ $member->member_code }})
              </option>
              @endforeach
            </select>
            @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="row">
            <!-- Package Selection -->
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Pilih Paket Membership <span class="text-danger">*</span></label>
              <select name="membership_package_id" id="packageSelect" class="form-select @error('membership_package_id') is-invalid @enderror" required>
                <option value="">— Pilih Paket —</option>
                @foreach($packages as $package)
                <option value="{{ $package->id }}" 
                        data-price="{{ (int)$package->price }}" 
                        data-duration="{{ $package->duration_days }}"
                        {{ old('membership_package_id') == $package->id ? 'selected' : '' }}>
                  {{ $package->name }} — Rp {{ number_format($package->price, 0, ',', '.') }} ({{ $package->duration_days }} Hari)
                </option>
                @endforeach
              </select>
              @error('membership_package_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <!-- Start Date -->
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Tanggal Mulai Membership <span class="text-danger">*</span></label>
              <input type="date" name="start_date" id="startDateInput" class="form-control @error('start_date') is-invalid @enderror"
                value="{{ old('start_date', date('Y-m-d')) }}" required>
              <div class="form-text text-muted" style="font-size:0.75rem;">
                *Jika member memiliki paket aktif, sistem akan mengantrekan aktivasi secara otomatis setelah paket sebelumnya habis.
              </div>
              @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          <div class="row">
            <!-- Payment Method -->
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
              <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tunai / Cash</option>
                <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS / E-Wallet</option>
                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Kartu Debit / Kredit</option>
              </select>
              @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <!-- Discount Input -->
            <div class="col-md-3 mb-3">
              <label class="form-label fw-semibold">Diskon (Rp)</label>
              <input type="number" name="discount" id="discountInput" class="form-control"
                value="{{ old('discount', 0) }}" min="0" placeholder="0">
            </div>

            <!-- Tax Input -->
            <div class="col-md-3 mb-3">
              <label class="form-label fw-semibold">Biaya Tambahan / Pajak (Rp)</label>
              <input type="number" name="tax" id="taxInput" class="form-control"
                value="{{ old('tax', 0) }}" min="0" placeholder="0">
            </div>
          </div>

          <!-- Checkout Invoice Summary Box -->
          <div class="p-3 rounded-3 mt-4 border" style="background-color: var(--bs-tertiary-bg);">
            <div class="fw-bold border-bottom pb-2 mb-2 text-dark" style="font-size:0.95rem;">Ringkasan Invoice</div>
            
            <div class="d-flex justify-content-between mb-1" style="font-size: 0.875rem;">
              <span class="text-muted">Harga Paket:</span>
              <span class="fw-semibold text-dark" id="txtSubtotal">Rp 0</span>
            </div>
            
            <div class="d-flex justify-content-between mb-1" style="font-size: 0.875rem;">
              <span class="text-muted">Diskon:</span>
              <span class="fw-semibold text-success" id="txtDiscount">- Rp 0</span>
            </div>

            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom" style="font-size: 0.875rem;">
              <span class="text-muted">Pajak / Biaya Tambahan:</span>
              <span class="fw-semibold text-dark" id="txtTax">+ Rp 0</span>
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-dark" style="font-size: 1.05rem;">Total Tagihan:</span>
              <span class="fs-4 fw-bold text-danger" id="txtTotal">Rp 0</span>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger"><i class="bi bi-credit-card-2-back-fill me-1"></i> Proses Pembayaran</button>
            <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">Batal</a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
  // Aktifkan Select2 pencarian member
  $('#memberSelect').select2({
    placeholder: 'Cari nama atau kode member...',
    width: '100%'
  });

  // Hitung invoice otomatis
  const packageSelect = document.getElementById('packageSelect');
  const discountInput = document.getElementById('discountInput');
  const taxInput      = document.getElementById('taxInput');
  
  const txtSubtotal   = document.getElementById('txtSubtotal');
  const txtDiscount   = document.getElementById('txtDiscount');
  const txtTax        = document.getElementById('txtTax');
  const txtTotal      = document.getElementById('txtTotal');

  function calculateInvoice() {
    const selectedOption = packageSelect.options[packageSelect.selectedIndex];
    const price = selectedOption && selectedOption.dataset.price ? parseFloat(selectedOption.dataset.price) : 0;
    const discount = parseFloat(discountInput.value) || 0;
    const tax = parseFloat(taxInput.value) || 0;
    
    let total = price - discount + tax;
    if (total < 0) total = 0;

    // Format Rupiah
    txtSubtotal.textContent = 'Rp ' + price.toLocaleString('id-ID');
    txtDiscount.textContent = '- Rp ' + discount.toLocaleString('id-ID');
    txtTax.textContent = '+ Rp ' + tax.toLocaleString('id-ID');
    txtTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
  }

  packageSelect.addEventListener('change', calculateInvoice);
  discountInput.addEventListener('input', calculateInvoice);
  taxInput.addEventListener('input', calculateInvoice);

  calculateInvoice(); // Run initial
});
</script>
@endpush
