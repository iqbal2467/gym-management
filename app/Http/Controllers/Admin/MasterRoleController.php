<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterRoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::orderBy('sort_order')->get();
        return view('admin.master.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('admin.master.roles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:50', 'unique:roles,name', 'regex:/^[a-z_]+$/'],
            'display_name' => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string'],
            'color'        => ['nullable', 'string', 'max:7'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
            'is_active'    => ['nullable', 'boolean'],
        ], [
            'name.regex' => 'Nama role hanya boleh huruf kecil dan underscore (contoh: super_admin).',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? Role::max('sort_order') + 1;
        $data['is_active'] = $request->has('is_active');

        Role::create($data);

        return redirect()->route('admin.master.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role): View
    {
        return view('admin.master.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:50', 'unique:roles,name,' . $role->id, 'regex:/^[a-z_]+$/'],
            'display_name' => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string'],
            'color'        => ['nullable', 'string', 'max:7'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ], [
            'name.regex' => 'Nama role hanya boleh huruf kecil dan underscore (contoh: super_admin).',
        ]);

        $data['is_active'] = $request->has('is_active');
        $role->update($data);

        return redirect()->route('admin.master.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh ' . $role->users()->count() . ' pengguna.');
        }

        $role->delete();

        return redirect()->route('admin.master.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
