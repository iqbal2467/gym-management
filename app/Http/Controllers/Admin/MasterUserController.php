<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MasterUserController extends Controller
{
    public function index(): View
    {
        $users = User::with(['roles', 'branch'])->orderBy('name')->get();
        return view('admin.master.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles    = Role::where('is_active', true)->orderBy('sort_order')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('admin.master.users.create', compact('roles', 'branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'role_ids'  => ['required', 'array', 'min:1'],
            'role_ids.*' => ['exists:roles,id'],
        ], [
            'role_ids.required' => 'Pilih minimal satu role untuk pengguna ini.',
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'branch_id' => $data['branch_id'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        $user->roles()->sync($data['role_ids']);

        return redirect()->route('admin.master.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $roles       = Role::where('is_active', true)->orderBy('sort_order')->get();
        $branches    = Branch::where('is_active', true)->orderBy('name')->get();
        $userRoleIds = $user->roles()->pluck('roles.id')->toArray();
        return view('admin.master.users.edit', compact('user', 'roles', 'branches', 'userRoleIds'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:users,email,' . $user->id],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'role_ids'  => ['required', 'array', 'min:1'],
            'role_ids.*' => ['exists:roles,id'],
        ], [
            'role_ids.required' => 'Pilih minimal satu role untuk pengguna ini.',
        ]);

        $updateData = [
            'name'      => $data['name'],
            'email'     => $data['email'],
            'branch_id' => $data['branch_id'] ?? null,
            'is_active' => $request->has('is_active'),
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);
        $user->roles()->sync($data['role_ids']);

        return redirect()->route('admin.master.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.master.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
