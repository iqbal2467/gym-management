<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterBranchController extends Controller
{
    public function index(): View
    {
        $branches = Branch::orderBy('name')->get();
        return view('admin.master.branches.index', compact('branches'));
    }

    public function create(): View
    {
        return view('admin.master.branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'address'      => ['nullable', 'string', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'manager_name' => ['nullable', 'string', 'max:100'],
        ]);

        $data['is_active'] = $request->has('is_active');

        Branch::create($data);

        return redirect()->route('admin.master.branches.index')
            ->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function edit(Branch $branch): View
    {
        return view('admin.master.branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'address'      => ['nullable', 'string', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'manager_name' => ['nullable', 'string', 'max:100'],
        ]);

        $data['is_active'] = $request->has('is_active');
        $branch->update($data);

        return redirect()->route('admin.master.branches.index')
            ->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        // Cek jika cabang terhubung dengan pengguna atau anggota
        if ($branch->users()->count() > 0 || $branch->members()->count() > 0) {
            return back()->with('error', 'Cabang tidak dapat dihapus karena masih terikat dengan data pengguna atau anggota.');
        }

        $branch->delete();

        return redirect()->route('admin.master.branches.index')
            ->with('success', 'Cabang berhasil dihapus.');
    }
}
