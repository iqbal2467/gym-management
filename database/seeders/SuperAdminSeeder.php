<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@gymfit.com'],
            [
                'name'      => 'Super Administrator',
                'email'     => 'superadmin@gymfit.com',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdmin->roles()->syncWithoutDetaching([$superAdminRole->id]);
        }

        $this->command->info('✅ Super Admin berhasil dibuat!');
        $this->command->info('   Email    : superadmin@gymfit.com');
        $this->command->info('   Password : password');
    }
}
