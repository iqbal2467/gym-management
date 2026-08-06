<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Urutan penting: Role → Menu → RoleMenu → SuperAdmin
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,              // 1. Buat semua role
            MenuSeeder::class,              // 2. Buat semua menu
            RoleMenuSeeder::class,          // 3. Assign menu ke role
            SuperAdminSeeder::class,        // 4. Buat akun super admin pertama
            BranchSeeder::class,            // 5. Buat cabang awal
            MembershipPackageSeeder::class, // 6. Buat paket membership
            MemberSeeder::class,            // 7. Buat anggota gym dummy
        ]);
    }
}
