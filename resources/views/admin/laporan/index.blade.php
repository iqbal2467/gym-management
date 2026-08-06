@extends('layouts.admin')
@section('title', 'Laporan & Statistik')
@section('page-title', 'Laporan & Statistik')

@push('styles')
<style>
.stat-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    position: relative;
    background: #fff;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(232, 49, 43, 0.15);
}
.stat-card .card-body {
    padding: 1.5rem;
    z-index: 2;
    position: relative;
}
.stat-title {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #6c757d;
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2b2b2b;
    margin-bottom: 0;
}
.stat-icon {
    font-size: 3rem;
    color: rgba(232, 49, 43, 0.15);
    position: absolute;
    right: 20px;
    bottom: -10px;
    transition: all 0.3s ease;
    z-index: 1;
}
.stat-card:hover .stat-icon {
    color: rgba(232, 49, 43, 0.8);
    transform: scale(1.1) rotate(-5deg);
}
.chart-container {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    height: 100%;
}
.chart-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}
.transaction-container {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
}
.table-custom th {
    font-weight: 600;
    color: #6c757d;
    background: #f8f9fa;
    border-bottom: none;
    padding: 12px 15px;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.table-custom td {
    vertical-align: middle;
    padding: 15px;
    font-size: 0.95rem;
    border-bottom: 1px solid #f1f1f1;
}
.table-custom tr:last-child td {
    border-bottom: none;
}
.table-custom tr:hover td {
    background-color: rgba(232, 49, 43, 0.02);
}
.badge-status {
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
}
.badge-lunas { background: rgba(25, 135, 84, 0.1); color: #198754; }
.badge-pending { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
</style>
@endpush

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat 1 -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="stat-title">Pendapatan (Bulan Ini)</h6>
                <h3 class="stat-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
                <i class="bi bi-wallet2 stat-icon"></i>
            </div>
        </div>
    </div>
    <!-- Stat 2 -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="stat-title">Total Pendapatan</h6>
                <h3 class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <i class="bi bi-cash-stack stat-icon"></i>
            </div>
        </div>
    </div>
    <!-- Stat 3 -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="stat-title">Member Aktif</h6>
                <h3 class="stat-value">{{ number_format($activeMembers, 0, ',', '.') }}</h3>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <!-- Stat 4 -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="stat-title">Total Member</h6>
                <h3 class="stat-value">{{ number_format($totalMembers, 0, ',', '.') }}</h3>
                <i class="bi bi-person-plus-fill stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Chart Pendapatan -->
    <div class="col-lg-8">
        <div class="chart-container">
            <h5 class="chart-title"><i class="bi bi-graph-up text-danger me-2"></i>Tren Pendapatan (6 Bulan Terakhir)</h5>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Chart Popularitas Paket -->
    <div class="col-lg-4">
        <div class="chart-container">
            <h5 class="chart-title"><i class="bi bi-pie-chart-fill text-danger me-2"></i>Popularitas Paket</h5>
            <div style="height: 300px; display: flex; justify-content: center; align-items: center;">
                <canvas id="packageChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="transaction-container">
            <h5 class="chart-title"><i class="bi bi-receipt text-danger me-2"></i>Transaksi Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Member</th>
                            <th>Metode</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $trx)
                        <tr>
                            <td>
                                <a href="{{ route('admin.pembayaran.show', $trx->id) }}" class="text-danger fw-bold text-decoration-none">
                                    {{ $trx->invoice_number }}
                                </a>
                            </td>
                            <td>{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-secondary rounded-circle text-white d-flex align-items-center justify-content-center" style="width:30px;height:30px;font-size:0.8rem;font-weight:bold;">
                                        {{ strtoupper(substr($trx->member->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-medium">{{ $trx->member->name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ strtoupper($trx->payment_method) }}</span>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if(strtolower($trx->status) === 'lunas')
                                    <span class="badge-status badge-lunas"><i class="bi bi-check-circle me-1"></i>Lunas</span>
                                @else
                                    <span class="badge-status badge-pending"><i class="bi bi-clock me-1"></i>Pending</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-light"></i>
                                Belum ada transaksi terbaru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ── Data Pendapatan (Line Chart) ──
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const labels = {!! json_encode($labels) !!};
    const revenueValues = {!! json_encode($revenueValues) !!};

    const gradient = revCtx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(232, 49, 43, 0.5)');
    gradient.addColorStop(1, 'rgba(232, 49, 43, 0.0)');

    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revenueValues,
                borderColor: '#e8312b',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#e8312b',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f1f1', drawBorder: false },
                    ticks: {
                        callback: function(value) {
                            if(value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                            if(value >= 1000) return 'Rp ' + (value / 1000) + ' K';
                            return 'Rp ' + value;
                        },
                        font: { family: "'Outfit', sans-serif" }
                    }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { family: "'Outfit', sans-serif" } }
                }
            }
        }
    });

    // ── Data Popularitas Paket (Doughnut Chart) ──
    const pkgCtx = document.getElementById('packageChart').getContext('2d');
    const packageLabels = {!! json_encode($packageLabels) !!};
    const packageValues = {!! json_encode($packageValues) !!};

    const bgColors = [
        '#e8312b', '#198754', '#0d6efd', '#ffc107', '#6f42c1', '#fd7e14'
    ];

    new Chart(pkgCtx, {
        type: 'doughnut',
        data: {
            labels: packageLabels,
            datasets: [{
                data: packageValues,
                backgroundColor: bgColors,
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { family: "'Outfit', sans-serif", size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.label + ': ' + context.parsed + ' Member';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
