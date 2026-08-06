<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::with('branch')->orderBy('id', 'desc')->get();
        return view('admin.members.index', compact('members'));
    }

    public function create(): View
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('admin.members.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:150'],
            'email'         => ['nullable', 'email', 'unique:members,email'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'gender'        => ['nullable', 'in:laki-laki,perempuan'],
            'date_of_birth' => ['nullable', 'date'],
            'joined_at'     => ['required', 'date'],
            'branch_id'     => ['required', 'exists:branches,id'],
            'status'        => ['required', 'in:aktif,nonaktif,pending'],
            'address'       => ['nullable', 'string'],
        ]);

        // Generate kode member otomatis (Format: MEM-000001)
        $lastMember = Member::withTrashed()->orderBy('id', 'desc')->first();
        $nextId = $lastMember ? $lastMember->id + 1 : 1;
        $data['member_code'] = 'MEM-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
        
        // Generate string QR Code (berisi kode member)
        $data['qr_code'] = $data['member_code'];
        
        // Disimpan oleh user yang sedang login
        $data['created_by'] = Auth::id();

        Member::create($data);

        return redirect()->route('admin.members.index')
            ->with('success', "Anggota {$data['name']} berhasil didaftarkan dengan kode {$data['member_code']}.");
    }

    public function show(Member $member): View
    {
        // Load relasi pendukung untuk riwayat aktivitas member
        $member->load(['branch', 'creator', 'memberships.package', 'checkIns.branch', 'bookings.schedule.classType', 'notes.creator']);
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('admin.members.edit', compact('member', 'branches'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:150'],
            'email'         => ['nullable', 'email', 'unique:members,email,' . $member->id],
            'phone'         => ['nullable', 'string', 'max:20'],
            'gender'        => ['nullable', 'in:laki-laki,perempuan'],
            'date_of_birth' => ['nullable', 'date'],
            'joined_at'     => ['required', 'date'],
            'branch_id'     => ['required', 'exists:branches,id'],
            'status'        => ['required', 'in:aktif,nonaktif,pending'],
            'address'       => ['nullable', 'string'],
        ]);

        $member->update($data);

        return redirect()->route('admin.members.index')
            ->with('success', "Data anggota {$member->name} berhasil diperbarui.");
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete(); // Soft delete

        return redirect()->route('admin.members.index')
            ->with('success', "Anggota {$member->name} berhasil dinonaktifkan (soft delete).");
    }
}
