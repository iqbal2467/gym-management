<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPackage;
use App\Models\Payment;
use App\Models\PaymentItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with(['member', 'processor'])->orderBy('id', 'desc')->get();
        return view('admin.pembayaran.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $members = Member::where('status', '!=', 'nonaktif')->orderBy('name')->get();
        $packages = MembershipPackage::where('is_active', true)->orderBy('sort_order')->get();
        
        // Opsional: Jika diakses dari tombol pendaftaran di detail member
        $selectedMemberId = $request->query('member_id');

        return view('admin.pembayaran.create', compact('members', 'packages', 'selectedMemberId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'member_id'             => ['required', 'exists:members,id'],
            'membership_package_id' => ['required', 'exists:membership_packages,id'],
            'discount'              => ['nullable', 'numeric', 'min:0'],
            'tax'                   => ['nullable', 'numeric', 'min:0'],
            'payment_method'        => ['required', 'in:cash,bank_transfer,qris,card'],
            'start_date'            => ['required', 'date'],
        ]);

        $memberId = $request->input('member_id');
        $packageId = $request->input('membership_package_id');
        $package = MembershipPackage::findOrFail($packageId);

        // Hitung Keuangan
        $amount = (float) $package->price;
        $discount = (float) $request->input('discount', 0);
        $tax = (float) $request->input('tax', 0);
        $totalAmount = $amount - $discount + $tax;
        if ($totalAmount < 0) {
            $totalAmount = 0;
        }

        DB::beginTransaction();
        try {
            // 1. Generate Invoice Number (Format: INV-YYYYMMDD-XXXX)
            $today = Carbon::today()->format('Ymd');
            $countToday = Payment::whereDate('created_at', Carbon::today())->count() + 1;
            $invoiceNumber = 'INV-' . $today . '-' . str_pad($countToday, 4, '0', STR_PAD_LEFT);

            // 2. Simpan Data Pembayaran
            $payment = Payment::create([
                'invoice_number' => $invoiceNumber,
                'member_id'      => $memberId,
                'payment_date'   => Carbon::parse($request->input('start_date')),
                'subtotal'       => $amount,
                'discount'       => $discount,
                'tax'            => $tax,
                'total_amount'   => $totalAmount,
                'payment_method' => $request->input('payment_method'),
                'status'         => 'lunas', // Default lunas karena diproses oleh kasir langsung
                'paid_at'        => Carbon::now(),
                'processed_by'   => Auth::id(),
            ]);

            // 3. Simpan Item Detail Pembayaran
            PaymentItem::create([
                'payment_id'   => $payment->id,
                'item_type'    => 'membership',
                'description'  => "Pembelian Paket: " . $package->name,
                'quantity'     => 1,
                'unit_price'   => $amount,
                'total_price'  => $amount,
                'reference_id' => $package->id,
            ]);

            // 4. Hitung Masa Aktif Membership (Queued Logic jika ada paket aktif)
            $nowStr = Carbon::now()->format('Y-m-d');
            $latestActiveMembership = MemberMembership::where('member_id', $memberId)
                ->where('status', 'aktif')
                ->where('end_date', '>=', $nowStr)
                ->orderBy('end_date', 'desc')
                ->first();

            // Jika ada paket aktif, mulai setelah paket tersebut berakhir. Jika tidak, mulai sesuai tanggal input.
            $startDate = $latestActiveMembership 
                ? Carbon::parse($latestActiveMembership->end_date)->addDay() 
                : Carbon::parse($request->input('start_date'));
            
            $endDate = (clone $startDate)->addDays($package->duration_days - 1);

            MemberMembership::create([
                'member_id'             => $memberId,
                'membership_package_id' => $package->id,
                'payment_id'            => $payment->id,
                'start_date'            => $startDate->format('Y-m-d'),
                'end_date'              => $endDate->format('Y-m-d'),
                'status'                => 'aktif',
            ]);

            // 5. Update Status Member menjadi Aktif
            $member = Member::findOrFail($memberId);
            $member->update(['status' => 'aktif']);

            DB::commit();

            return redirect()->route('admin.pembayaran.show', $payment)
                ->with('success', 'Transaksi kasir berhasil diproses.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Payment $payment): View
    {
        $payment->load(['member.branch', 'processor', 'items']);
        return view('admin.pembayaran.show', compact('payment'));
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        // Fitur Batal Transaksi (Refund/Void)
        DB::beginTransaction();
        try {
            $payment->update(['status' => 'batal']);
            
            // Nonaktifkan/Batalkan membership yang terikat dengan transaksi ini
            MemberMembership::where('payment_id', $payment->id)->update(['status' => 'expired']);

            // Cek apakah member punya membership aktif lain. Jika tidak, ganti status member
            $hasOtherActive = MemberMembership::where('member_id', $payment->member_id)
                ->where('status', 'aktif')
                ->where('end_date', '>=', Carbon::now()->format('Y-m-d'))
                ->exists();

            if (!$hasOtherActive) {
                $payment->member->update(['status' => 'nonaktif']);
            }

            DB::commit();
            return redirect()->route('admin.pembayaran.index')
                ->with('success', 'Transaksi Invoice ' . $payment->invoice_number . ' berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }
}
