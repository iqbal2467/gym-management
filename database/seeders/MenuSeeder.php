<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus semua menu terlebih dahulu untuk menghindari duplikasi
        Menu::query()->delete();

        // ── Menu Utama (Parent) ───────────────────────────────────────────
        $menus = [
            [
                'name'         => 'dashboard',
                'display_name' => 'Dashboard',
                'icon'         => 'bi-speedometer2',
                'route'        => 'admin.dashboard',
                'parent_id'    => null,
                'sort_order'   => 1,
            ],
            [
                'name'         => 'members',
                'display_name' => 'Member',
                'icon'         => 'bi-people',
                'route'        => 'admin.members.index',
                'parent_id'    => null,
                'sort_order'   => 2,
            ],
            [
                'name'         => 'membership',
                'display_name' => 'Membership',
                'icon'         => 'bi-card-checklist',
                'route'        => 'admin.membership.index',
                'parent_id'    => null,
                'sort_order'   => 3,
            ],
            [
                'name'         => 'checkin',
                'display_name' => 'Check-in',
                'icon'         => 'bi-box-arrow-in-right',
                'route'        => 'admin.checkin.index',
                'parent_id'    => null,
                'sort_order'   => 4,
            ],
            [
                'name'         => 'kelas',
                'display_name' => 'Kelas',
                'icon'         => 'bi-calendar-event',
                'route'        => 'admin.kelas.index',
                'parent_id'    => null,
                'sort_order'   => 5,
            ],
            [
                'name'         => 'trainer',
                'display_name' => 'Trainer',
                'icon'         => 'bi-person-badge',
                'route'        => 'admin.trainer.index',
                'parent_id'    => null,
                'sort_order'   => 6,
            ],
            [
                'name'         => 'pembayaran',
                'display_name' => 'Pembayaran',
                'icon'         => 'bi-wallet2',
                'route'        => 'admin.pembayaran.index',
                'parent_id'    => null,
                'sort_order'   => 7,
            ],
            [
                'name'         => 'inventaris',
                'display_name' => 'Inventaris',
                'icon'         => 'bi-box-seam',
                'route'        => 'admin.inventaris.index',
                'parent_id'    => null,
                'sort_order'   => 8,
            ],
            [
                'name'         => 'laporan',
                'display_name' => 'Laporan',
                'icon'         => 'bi-bar-chart-line',
                'route'        => 'admin.laporan.index',
                'parent_id'    => null,
                'sort_order'   => 9,
            ],
            [
                'name'         => 'pengaturan',
                'display_name' => 'Pengaturan',
                'icon'         => 'bi-gear',
                'route'        => null,  // Menu induk tidak punya route sendiri
                'parent_id'    => null,
                'sort_order'   => 10,
            ],
        ];

        $createdMenus = [];
        foreach ($menus as $menu) {
            $createdMenus[$menu['name']] = Menu::create($menu);
        }

        // ── Submenu dari "Pengaturan" ─────────────────────────────────────
        $pengaturanId = $createdMenus['pengaturan']->id;

        $submenus = [
            [
                'name'         => 'master_role',
                'display_name' => 'Master Role',
                'icon'         => 'bi-shield-check',
                'route'        => 'admin.master.roles.index',
                'parent_id'    => $pengaturanId,
                'sort_order'   => 1,
            ],
            [
                'name'         => 'master_menu',
                'display_name' => 'Master Menu',
                'icon'         => 'bi-layout-sidebar',
                'route'        => 'admin.master.menus.index',
                'parent_id'    => $pengaturanId,
                'sort_order'   => 2,
            ],
            [
                'name'         => 'hak_akses',
                'display_name' => 'Hak Akses',
                'icon'         => 'bi-lock',
                'route'        => 'admin.master.role-menus.index',
                'parent_id'    => $pengaturanId,
                'sort_order'   => 3,
            ],
            [
                'name'         => 'master_user',
                'display_name' => 'Master User',
                'icon'         => 'bi-people-fill',
                'route'        => 'admin.master.users.index',
                'parent_id'    => $pengaturanId,
                'sort_order'   => 4,
            ],
            [
                'name'         => 'master_cabang',
                'display_name' => 'Master Cabang',
                'icon'         => 'bi-building',
                'route'        => 'admin.master.branches.index',
                'parent_id'    => $pengaturanId,
                'sort_order'   => 5,
            ],
            [
                'name'         => 'master_paket',
                'display_name' => 'Master Paket',
                'icon'         => 'bi-box-seam',
                'route'        => 'admin.master.packages.index',
                'parent_id'    => $pengaturanId,
                'sort_order'   => 6,
            ],
        ];

        foreach ($submenus as $submenu) {
            Menu::create($submenu);
        }
    }
}
