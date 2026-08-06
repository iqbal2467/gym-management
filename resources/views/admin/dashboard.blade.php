@extends('layouts.admin')

@section('title', 'Admin Dashboard - GYM FIT')
@section('page-title', 'Dashboard Ringkasan')

@section('content')
<!-- Info boxes (Stat Cards) -->
<div class="row">
  <div class="col-12 col-sm-6 col-md-3 mb-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="flex-shrink-0 bg-primary text-white rounded-3 p-3 me-3">
          <i class="bi bi-people fs-2"></i>
        </div>
        <div>
          <h6 class="card-subtitle text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Total Anggota</h6>
          <h4 class="card-title mb-0 fw-bold">1,248</h4>
        </div>
      </div>
    </div>
  </div>
  <!-- /.col -->

  <div class="col-12 col-sm-6 col-md-3 mb-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="flex-shrink-0 bg-success text-white rounded-3 p-3 me-3">
          <i class="bi bi-check-circle fs-2"></i>
        </div>
        <div>
          <h6 class="card-subtitle text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Anggota Aktif</h6>
          <h4 class="card-title mb-0 fw-bold">982</h4>
        </div>
      </div>
    </div>
  </div>
  <!-- /.col -->

  <div class="col-12 col-sm-6 col-md-3 mb-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="flex-shrink-0 bg-warning text-white rounded-3 p-3 me-3">
          <i class="bi bi-calendar-check fs-2"></i>
        </div>
        <div>
          <h6 class="card-subtitle text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Kelas Hari Ini</h6>
          <h4 class="card-title mb-0 fw-bold">12 Kelas</h4>
        </div>
      </div>
    </div>
  </div>
  <!-- /.col -->

  <div class="col-12 col-sm-6 col-md-3 mb-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="flex-shrink-0 bg-danger text-white rounded-3 p-3 me-3">
          <i class="bi bi-currency-dollar fs-2"></i>
        </div>
        <div>
          <h6 class="card-subtitle text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Pendapatan Bulan Ini</h6>
          <h4 class="card-title mb-0 fw-bold">Rp 45.8M</h4>
        </div>
      </div>
    </div>
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->

<!-- Main row -->
<div class="row">
  <!-- Left col -->
  <div class="col-lg-7 mb-4">
    <!-- Card Jadwal Kelas Terdekat -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4">
        <h5 class="card-title mb-0 fw-bold">Jadwal Kelas Terdekat</h5>
        <span class="badge bg-primary">Hari Ini</span>
      </div>
      <div class="card-body px-4 pb-4">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th class="text-muted fw-semibold">Nama Kelas</th>
                <th class="text-muted fw-semibold">Instruktur</th>
                <th class="text-muted fw-semibold">Waktu</th>
                <th class="text-muted fw-semibold">Kapasitas</th>
                <th class="text-muted fw-semibold">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Yoga Flex</strong></td>
                <td>Siska Amelia</td>
                <td>08:00 - 09:30</td>
                <td>15 / 20</td>
                <td><span class="badge bg-success">Berjalan</span></td>
              </tr>
              <tr>
                <td><strong>Zumba Fitness</strong></td>
                <td>Budi Santoso</td>
                <td>14:00 - 15:30</td>
                <td>25 / 25</td>
                <td><span class="badge bg-warning text-dark">Penuh</span></td>
              </tr>
              <tr>
                <td><strong>Body Pump</strong></td>
                <td>Reza Haris</td>
                <td>16:00 - 17:00</td>
                <td>8 / 15</td>
                <td><span class="badge bg-info">Mendatang</span></td>
              </tr>
              <tr>
                <td><strong>Cardio HIIT</strong></td>
                <td>Reza Haris</td>
                <td>19:00 - 20:00</td>
                <td>12 / 20</td>
                <td><span class="badge bg-info">Mendatang</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- /.col -->

  <!-- Right col -->
  <div class="col-lg-5 mb-4">
    <!-- Card Pendaftaran Terbaru -->
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="card-title mb-0 fw-bold">Anggota Baru Mendaftar</h5>
      </div>
      <div class="card-body px-4 pb-4">
        <div class="d-flex align-items-center mb-3">
          <div class="bg-light rounded-circle p-2 me-3">
            <i class="bi bi-person fs-4"></i>
          </div>
          <div class="flex-grow-1">
            <h6 class="mb-0 fw-bold">Andi Wijaya</h6>
            <small class="text-muted">Paket Bulanan - Premium</small>
          </div>
          <span class="text-muted" style="font-size: 0.85rem;">5 menit yang lalu</span>
        </div>
        
        <div class="d-flex align-items-center mb-3">
          <div class="bg-light rounded-circle p-2 me-3">
            <i class="bi bi-person fs-4"></i>
          </div>
          <div class="flex-grow-1">
            <h6 class="mb-0 fw-bold">Dewi Lestari</h6>
            <small class="text-muted">Paket 3 Bulan - Regular</small>
          </div>
          <span class="text-muted" style="font-size: 0.85rem;">15 menit yang lalu</span>
        </div>

        <div class="d-flex align-items-center mb-3">
          <div class="bg-light rounded-circle p-2 me-3">
            <i class="bi bi-person fs-4"></i>
          </div>
          <div class="flex-grow-1">
            <h6 class="mb-0 fw-bold">Rian Hidayat</h6>
            <small class="text-muted">Paket Bulanan - Student</small>
          </div>
          <span class="text-muted" style="font-size: 0.85rem;">1 jam yang lalu</span>
        </div>

        <div class="d-flex align-items-center">
          <div class="bg-light rounded-circle p-2 me-3">
            <i class="bi bi-person fs-4"></i>
          </div>
          <div class="flex-grow-1">
            <h6 class="mb-0 fw-bold">Siti Rahma</h6>
            <small class="text-muted">Paket Tahunan - VIP</small>
          </div>
          <span class="text-muted" style="font-size: 0.85rem;">3 jam yang lalu</span>
        </div>
      </div>
    </div>
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
@endsection
