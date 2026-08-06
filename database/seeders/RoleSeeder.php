<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'         => 'super_admin',
                'display_name' => 'Super Admin',
                'description'  => 'Akses penuh ke semua fitur dan pengaturan sistem.',
                'color'        => '#dc3545',
                'sort_order'   => 1,
            ],
            [
                'name'         => 'admin',
                'display_name' => 'Admin',
                'description'  => 'Akses ke sebagian besar fitur manajemen gym.',
                'color'        => '#0d6efd',
                'sort_order'   => 2,
            ],
            [
                'name'         => 'staff',
                'display_name' => 'Staff',
                'description'  => 'Akses operasional terbatas (check-in, pembayaran, kelas).',
                'color'        => '#198754',
                'sort_order'   => 3,
            ],
            [
                'name'         => 'customer',
                'display_name' => 'Customer / Member',
                'description'  => 'Akses untuk anggota gym (profil, membership, booking kelas).',
                'color'        => '#6c757d',
                'sort_order'   => 4,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}
