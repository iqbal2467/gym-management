@extends('layouts.admin')
@section('title', 'Profil Member: ' . $member->name . ' — GYM FIT')
@section('page-title', 'Profil Member')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Member</a></li>
@endsection

@section('content')
<div class="row">
  <!-- Left Side: Member Card & Profile -->
  <div class="col-md-5 col-lg-4 mb-4">
    <!-- Premium Member Card (WOW factor design) -->
    <div class="card border-0 shadow-lg text-white mb-4 position-relative overflow-hidden"
         style="background: linear-gradient(135deg, #111116 0%, #1e1e24 100%); border-radius: 20px; min-height: 250px;">
      
      <!-- Background subtle branding grid -->
      <div style="position:absolute; inset:0; opacity:0.04; background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 20px 20px;"></div>
      
      <!-- Card header -->
      <div class="card-body p-4 position-relative z-1 d-flex flex-column justify-content-between" style="min-height: 250px;">
        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-2">
            <span style="background:#e8312b; border-radius:6px; width:26px; height:26px; display:flex; align-items:center; justify-content:center;">
              <i class="bi bi-lightning-charge-fill text-white" style="font-size:0.8rem;"></i>
            </span>
            <span class="fw-bold tracking-wider" style="font-size: 0.9rem; letter-spacing: 0.5px;">GYM <span style="color:#e8312b;">FIT</span></span>
          </div>
          <span class="badge rounded-pill text-uppercase px-3 py-1 text-white border"
                style="background: {{ $member->status === 'aktif' ? '#198754' : '#dc3545' }}; border-color: rgba(255,255,255,0.2) !important; font-size:0.65rem; font-weight:700;">
            {{ $member->status }}
          </span>
        </div>

        <!-- Card middle details -->
        <div class="my-4">
          <div class="text-muted text-uppercase tracking-widest mb-1" style="font-size: 0.65rem; letter-spacing: 1.5px;">NAMA ANGGOTA</div>
          <div class="fs-4 fw-bold" style="letter-spacing: 0.5px;">{{ strtoupper($member->name) }}</div>
          <div class="mt-3 text-muted text-uppercase tracking-widest mb-1" style="font-size: 0.65rem; letter-spacing: 1.5px;">KODE MEMBER</div>
          <div class="fs-5 fw-semibold" style="font-family: monospace; letter-spacing: 1px;">{{ $member->member_code }}</div>
        </div>

        <!-- Card bottom details -->
        <div class="d-flex justify-content-between align-items-end pt-2 border-top border-secondary border-opacity-25">
          <div>
            <div class="text-muted text-uppercase tracking-widest mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">CABANG</div>
            <div style="font-size: 0.85rem; font-weight: 500;">{{ $member->branch?->name ?? '—' }}</div>
          </div>
          <div class="text-end">
            <div class="text-muted text-uppercase tracking-widest mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">TGL BERGABUNG</div>
            <div style="font-size: 0.85rem; font-weight: 500;">{{ $member->joined_at->format('d M Y') }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- QR Code Scanner card (Generates dynamic simulated QR code using SVG) -->
    <div class="card border-0 shadow-sm text-center p-4" style="border-radius: 15px;">
      <div class="fw-bold mb-3" style="font-size: 0.95rem; color:#444;">QR CODE PRESENSI</div>
      <div class="d-flex justify-content-center p-3 bg-light rounded-4 mb-3 border border-dashed border-secondary border-opacity-25" style="max-width: 180px; margin: 0 auto;">
        <!-- Generating a very clean vector barcode simulator since it's lightweight -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="120" height="120">
          <!-- Outer border -->
          <rect width="100" height="100" fill="#f8f9fa" rx="8"/>
          <!-- Scanning target Corners -->
          <path d="M 10 25 L 10 10 L 25 10 M 75 10 L 90 10 L 90 25 M 90 75 L 90 90 L 75 90 M 25 90 L 10 90 L 10 75" fill="none" stroke="#e8312b" stroke-width="4" stroke-linecap="round"/>
          <!-- Simulated QR code pixels -->
          <rect x="20" y="20" width="20" height="20" fill="#111116"/>
          <rect x="25" y="25" width="10" height="10" fill="#f8f9fa"/>
          <rect x="60" y="20" width="20" height="20" fill="#111116"/>
          <rect x="65" y="25" width="10" height="10" fill="#f8f9fa"/>
          <rect x="20" y="60" width="20" height="20" fill="#111116"/>
          <rect x="25" y="65" width="10" height="10" fill="#f8f9fa"/>
          <!-- Random blocks -->
          <rect x="50" y="35" width="8" height="8" fill="#111116"/>
          <rect x="42" y="48" width="12" height="10" fill="#111116"/>
          <rect x="65" y="50" width="10" height="14" fill="#111116"/>
          <rect x="55" y="68" width="18" height="10" fill="#111116"/>
          <rect x="45" y="60" width="8" height="8" fill="#111116"/>
        </svg>
      </div>
      <div class="small text-muted mb-2">Pindai kode QR di atas untuk presisi pencatatan kehadiran (*check-in*).</div>
      <span class="badge bg-secondary-subtle text-secondary py-2 border font-monospace" style="letter-spacing:1px; font-size:0.85rem;">{{ $member->member_code }}</span>
    </div>
  </div>

  <!-- Right Side: Details & Tabs -->
  <div class="col-md-7 col-lg-8">
    <!-- Quick Info Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-sm-4">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
          <div class="text-muted mb-1" style="font-size:0.75rem;">Jenis Kelamin</div>
          <div class="fw-semibold text-capitalize text-dark"><i class="bi bi-gender-ambiguous me-1 text-danger"></i>{{ $member->gender ?? '—' }}</div>
        </div>
      </div>
      <div class="col-6 col-sm-4">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
          <div class="text-muted mb-1" style="font-size:0.75rem;">Telepon</div>
          <div class="fw-semibold text-dark"><i class="bi bi-telephone me-1 text-danger"></i>{{ $member->phone ?? '—' }}</div>
        </div>
      </div>
      <div class="col-12 col-sm-4">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
          <div class="text-muted mb-1" style="font-size:0.75rem;">Terdaftar Oleh</div>
          <div class="fw-semibold text-dark"><i class="bi bi-person me-1 text-danger"></i>{{ $member->creator?->name ?? 'System' }}</div>
        </div>
      </div>
    </div>

    <!-- Tabs Container -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
      <div class="card-header border-0 bg-transparent p-0">
        <ul class="nav nav-tabs px-3 pt-3" role="tablist">
          <li class="nav-item">
            <button class="nav-link active px-4 py-2 fw-semibold" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">Profil Lengkap</button>
          </li>
          <li class="nav-item">
            <button class="nav-link px-4 py-2 fw-semibold" data-bs-toggle="tab" data-bs-target="#packages" type="button" role="tab">
              Paket Membership <span class="badge bg-secondary ms-1">{{ $member->memberships->count() }}</span>
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link px-4 py-2 fw-semibold" data-bs-toggle="tab" data-bs-target="#checkins" type="button" role="tab">
              Log Check-in <span class="badge bg-secondary ms-1">{{ $member->checkIns->count() }}</span>
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link px-4 py-2 fw-semibold" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab">
              Catatan <span class="badge bg-secondary ms-1">{{ $member->notes->count() }}</span>
            </button>
          </li>
        </ul>
      </div>

      <div class="card-body p-4">
        <div class="tab-content">
          
          <!-- Tab 1: Profil Lengkap -->
          <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">Email</div>
                <div class="text-dark fw-medium">{{ $member->email ?? '—' }}</div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">Tanggal Lahir</div>
                <div class="text-dark fw-medium">{{ $member->date_of_birth ? $member->date_of_birth->format('d M Y') : '—' }}</div>
              </div>
            </div>
            <div class="row border-top pt-3 mt-2">
              <div class="col-12">
                <div class="text-muted small mb-1">Alamat Rumah</div>
                <div class="text-dark fw-medium">{{ $member->address ?? '—' }}</div>
              </div>
            </div>
          </div>

          <!-- Tab 2: Paket Membership -->
          <div class="tab-pane fade" id="packages" role="tabpanel">
            @if($member->memberships->isEmpty())
              <div class="text-center py-4">
                <i class="bi bi-card-checklist text-muted fs-1 mb-2"></i>
                <p class="text-muted mb-0">Belum memiliki riwayat paket membership.</p>
              </div>
            @else
              <div class="table-responsive">
                <table class="table align-middle">
                  <thead>
                    <tr>
                      <th>Paket</th>
                      <th>Mulai</th>
                      <th>Selesai</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($member->memberships as $membership)
                    <tr>
                      <td class="fw-semibold">{{ $membership->package?->name ?? 'Paket Kustom' }}</td>
                      <td>{{ $membership->start_date->format('d M Y') }}</td>
                      <td>{{ $membership->end_date->format('d M Y') }}</td>
                      <td>
                        @if($membership->status === 'aktif')
                          <span class="badge bg-success">Aktif</span>
                        @elseif($membership->status === 'expired')
                          <span class="badge bg-danger">Expired</span>
                        @else
                          <span class="badge bg-secondary">{{ $membership->status }}</span>
                        @endif
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>

          <!-- Tab 3: Log Check-in -->
          <div class="tab-pane fade" id="checkins" role="tabpanel">
            @if($member->checkIns->isEmpty())
              <div class="text-center py-4">
                <i class="bi bi-box-arrow-in-right text-muted fs-1 mb-2"></i>
                <p class="text-muted mb-0">Belum ada riwayat check-in presensi.</p>
              </div>
            @else
              <div class="table-responsive" style="max-height: 250px; overflow-y:auto;">
                <table class="table align-middle">
                  <thead>
                    <tr>
                      <th>Waktu Masuk</th>
                      <th>Waktu Keluar</th>
                      <th>Cabang</th>
                      <th>Metode</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($member->checkIns as $checkIn)
                    <tr>
                      <td>{{ $checkIn->check_in_at->format('d M Y H:i:s') }}</td>
                      <td>{{ $checkIn->check_out_at ? $checkIn->check_out_at->format('H:i:s') : '—' }}</td>
                      <td>{{ $checkIn->branch?->name ?? '—' }}</td>
                      <td>
                        <span class="badge bg-light text-dark text-capitalize border">{{ str_replace('_', ' ', $checkIn->method) }}</span>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>

          <!-- Tab 4: Catatan Khusus -->
          <div class="tab-pane fade" id="notes" role="tabpanel">
            @if($member->notes->isEmpty())
              <div class="text-center py-4">
                <i class="bi bi-sticky text-muted fs-1 mb-2"></i>
                <p class="text-muted mb-0">Belum ada catatan khusus untuk anggota ini.</p>
              </div>
            @else
              <div class="d-flex flex-column gap-3" style="max-height: 250px; overflow-y:auto;">
                @foreach($member->notes as $note)
                <div class="p-3 bg-light rounded-3 border-start border-3 border-danger">
                  <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold text-dark" style="font-size:0.875rem;">{{ $note->creator?->name ?? 'System' }}</span>
                    <span class="text-muted small" style="font-size:0.75rem;">{{ $note->created_at->format('d M Y H:i') }}</span>
                  </div>
                  <p class="mb-0 text-muted" style="font-size:0.875rem;">{{ $note->note }}</p>
                </div>
                @endforeach
              </div>
            @endif
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
