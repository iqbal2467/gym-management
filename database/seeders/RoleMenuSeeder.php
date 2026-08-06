<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleMenuSeeder extends Seeder
{
    public function run(): void
    {
        $allMenuIds    = Menu::pluck('id')->toArray();
        $superAdmin    = Role::where('name', 'super_admin')->first();
        $adminRole     = Role::where('name', 'admin')->first();
        $staffRole     = Role::where('name', 'staff')->first();
        $customerRole  = Role::where('name', 'customer')->first();

        // Super Admin → akses semua menu
        if ($superAdmin) {
            $superAdmin->menus()->sync($allMenuIds);
        }

        // Admin → semua kecuali Pengaturan (master role, menu, hak akses, user)
        if ($adminRole) {
            $adminMenus = Menu::whereNotIn('name', [
                'pengaturan', 'master_role', 'master_menu', 'hak_akses', 'master_user', 'master_cabang'
            ])->pluck('id')->toArray();
            $adminRole->menus()->sync($adminMenus);
        }

        // Staff → hanya operasional: dashboard, checkin, kelas, pembayaran
        if ($staffRole) {
            $staffMenus = Menu::whereIn('name', [
                'dashboard', 'checkin', 'kelas', 'pembayaran', 'members'
            ])->pluck('id')->toArray();
            $staffRole->menus()->sync($staffMenus);
        }

        // Customer → hanya dashboard, membership, kelas (booking)
        if ($customerRole) {
            $customerMenus = Menu::whereIn('name', [
                'dashboard', 'membership', 'kelas', 'checkin'
            ])->pluck('id')->toArray();
            $customerRole->menus()->sync($customerMenus);
        }
    }
}
