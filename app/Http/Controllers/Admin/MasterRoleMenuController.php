<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterRoleMenuController extends Controller
{
    public function index(): View
    {
        $roles = Role::orderBy('sort_order')->get();
        return view('admin.master.role-menus.index', compact('roles'));
    }

    /** Tampilkan form assignment hak akses untuk satu role */
    public function edit(Role $role): View
    {
        $allMenus = Menu::whereNull('parent_id')
            ->orderBy('sort_order')
            ->with(['children' => fn($q) => $q->orderBy('sort_order')])
            ->get();

        $assignedMenuIds = $role->menus()->pluck('menus.id')->toArray();

        return view('admin.master.role-menus.edit', compact('role', 'allMenus', 'assignedMenuIds'));
    }

    /** Simpan hak akses menu untuk role */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'menu_ids'   => ['nullable', 'array'],
            'menu_ids.*' => ['exists:menus,id'],
        ]);

        $menuIds = $request->menu_ids ?? [];

        // Sync: hapus yang lama, pasang yang baru
        $role->menus()->sync($menuIds);

        return redirect()->route('admin.master.role-menus.index')
            ->with('success', "Hak akses untuk role \"{$role->display_name}\" berhasil disimpan.");
    }
}
