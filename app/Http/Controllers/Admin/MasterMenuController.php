<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterMenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::whereNull('parent_id')
            ->orderBy('sort_order')
            ->with(['children' => fn($q) => $q->orderBy('sort_order')])
            ->get();

        return view('admin.master.menus.index', compact('menus'));
    }

    public function create(): View
    {
        $parentMenus = Menu::whereNull('parent_id')->orderBy('sort_order')->get();
        return view('admin.master.menus.create', compact('parentMenus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:50'],
            'display_name' => ['required', 'string', 'max:100'],
            'icon'         => ['nullable', 'string', 'max:100'],
            'route'        => ['nullable', 'string', 'max:200'],
            'parent_id'    => ['nullable', 'exists:menus,id'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? Menu::max('sort_order') + 1;

        Menu::create($data);

        return redirect()->route('admin.master.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $parentMenus = Menu::whereNull('parent_id')
            ->where('id', '!=', $menu->id)
            ->orderBy('sort_order')
            ->get();

        return view('admin.master.menus.edit', compact('menu', 'parentMenus'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:50'],
            'display_name' => ['required', 'string', 'max:100'],
            'icon'         => ['nullable', 'string', 'max:100'],
            'route'        => ['nullable', 'string', 'max:200'],
            'parent_id'    => ['nullable', 'exists:menus,id'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->has('is_active');
        $menu->update($data);

        return redirect()->route('admin.master.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('admin.master.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Endpoint AJAX untuk reorder menu (klik tombol ↑ ↓).
     * Menerima: [{id: 1, sort_order: 0}, {id: 2, sort_order: 1}, ...]
     */
    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'menus'             => ['required', 'array'],
            'menus.*.id'        => ['required', 'exists:menus,id'],
            'menus.*.sort_order' => ['required', 'integer'],
        ]);

        foreach ($request->menus as $item) {
            Menu::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true, 'message' => 'Urutan menu berhasil disimpan.']);
    }
}
