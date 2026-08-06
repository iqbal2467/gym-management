<?php

namespace Database\Seeders;

use App\Models\MembershipPackage;
use Illuminate\Database\Seeder;

class MembershipPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'          => 'Harian / Single Entry',
                'description'   => 'Akses gym penuh untuk 1 hari.',
                'price'         => 35000,
                'duration_days' => 1,
                'is_active'     => true,
            ],
            [
                'name'          => 'Bulanan Reguler',
                'description'   => 'Akses gym penuh selama 1 bulan.',
                'price'         => 250000,
                'duration_days' => 30,
                'is_active'     => true,
            ],
            [
                'name'          => 'Premium 3 Bulan',
                'description'   => 'Akses gym penuh selama 3 bulan + merchandise gratis.',
                'price'         => 650000,
                'duration_days' => 90,
                'is_active'     => true,
            ],
            [
                'name'          => 'Tahunan VIP Gold',
                'description'   => 'Akses gym penuh selama 1 tahun + handuk gratis + konsul pelatih.',
                'price'         => 2200000,
                'duration_days' => 365,
                'is_active'     => true,
            ],
        ];

        foreach ($packages as $pkg) {
            MembershipPackage::create($pkg);
        }
    }
}
