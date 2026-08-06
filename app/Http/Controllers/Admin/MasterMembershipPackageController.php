<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterMembershipPackageController extends Controller
{
    public function index(): View
    {
        $packages = MembershipPackage::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.master.packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.master.packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:100'],
            'price'                 => ['required', 'numeric', 'min:0'],
            'duration_days'         => ['required', 'integer', 'min:1'],
            'badge_color'           => ['nullable', 'string', 'max:7'], // Hex color code
            'sort_order'            => ['nullable', 'integer', 'min:0'],
            'description'           => ['nullable', 'string'],
        ]);

        $data['access_class']           = $request->has('access_class');
        $data['access_all_facilities']   = $request->has('access_all_facilities');
        $data['is_active']              = $request->has('is_active');
        $data['sort_order']             = $data['sort_order'] ?? 0;

        MembershipPackage::create($data);

        return redirect()->route('admin.master.packages.index')
            ->with('success', 'Paket membership berhasil ditambahkan.');
    }

    public function edit(MembershipPackage $package): View
    {
        return view('admin.master.packages.edit', compact('package'));
    }

    public function update(Request $request, MembershipPackage $package): RedirectResponse
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:100'],
            'price'                 => ['required', 'numeric', 'min:0'],
            'duration_days'         => ['required', 'integer', 'min:1'],
            'badge_color'           => ['nullable', 'string', 'max:7'],
            'sort_order'            => ['nullable', 'integer', 'min:0'],
            'description'           => ['nullable', 'string'],
        ]);

        $data['access_class']           = $request->has('access_class');
        $data['access_all_facilities']   = $request->has('access_all_facilities');
        $data['is_active']              = $request->has('is_active');
        $data['sort_order']             = $data['sort_order'] ?? 0;

        $package->update($data);

        return redirect()->route('admin.master.packages.index')
            ->with('success', 'Paket membership berhasil diperbarui.');
    }

    public function destroy(MembershipPackage $package): RedirectResponse
    {
        // Cek jika paket sudah dibeli/digunakan oleh member
        if ($package->memberMemberships()->count() > 0) {
            return back()->with('error', 'Paket tidak dapat dihapus karena masih terikat dengan data keanggotaan member.');
        }

        $package->delete();

        return redirect()->route('admin.master.packages.index')
            ->with('success', 'Paket membership berhasil dihapus.');
    }
}
