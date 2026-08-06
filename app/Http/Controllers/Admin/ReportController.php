<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\MemberMembership;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Total Pendapatan (Bulan Ini)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $monthlyRevenue = Payment::where('status', 'lunas')
            ->whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        // Total Pendapatan (Keseluruhan)
        $totalRevenue = Payment::where('status', 'lunas')->sum('total_amount');

        // 2. Member Aktif (Paket yang sedang berjalan)
        $activeMembers = MemberMembership::where('status', 'aktif')
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now())
            ->count();

        // 3. Member Baru (Bulan Ini)
        $newMembers = Member::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $totalMembers = Member::count();

        // 4. Data Chart: Pendapatan 6 Bulan Terakhir
        $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();
        
        $revenueData = Payment::select(
            DB::raw('SUM(total_amount) as total'),
            DB::raw("TO_CHAR(payment_date, 'YYYY-MM') as month")
        )
        ->where('status', 'lunas')
        ->where('payment_date', '>=', $sixMonthsAgo)
        ->groupBy(DB::raw("TO_CHAR(payment_date, 'YYYY-MM')"))
        ->orderBy(DB::raw("TO_CHAR(payment_date, 'YYYY-MM')"))
        ->get();

        // Siapkan array untuk Chart.js (6 bulan terakhir agar terurut rapi)
        $labels = [];
        $revenueValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthString = $date->format('Y-m');
            $labels[] = $date->translatedFormat('F Y');
            
            // Cari data
            $found = $revenueData->firstWhere('month', $monthString);
            $revenueValues[] = $found ? (float) $found->total : 0;
        }

        // 5. Data Chart: Popularitas Paket (Sepanjang Waktu)
        $packagePopularity = MemberMembership::select(
            'membership_packages.name',
            DB::raw('COUNT(member_memberships.id) as total')
        )
        ->join('membership_packages', 'member_memberships.membership_package_id', '=', 'membership_packages.id')
        ->groupBy('membership_packages.id', 'membership_packages.name')
        ->orderByDesc('total')
        ->get();

        $packageLabels = $packagePopularity->pluck('name')->toArray();
        $packageValues = $packagePopularity->pluck('total')->toArray();

        // 6. Transaksi Terakhir (10 Data)
        $recentTransactions = Payment::with(['member', 'processor'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.laporan.index', compact(
            'monthlyRevenue',
            'totalRevenue',
            'activeMembers',
            'newMembers',
            'totalMembers',
            'labels',
            'revenueValues',
            'packageLabels',
            'packageValues',
            'recentTransactions'
        ));
    }
}
