<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'name'         => 'Sudirman Elite Studio',
                'address'      => 'Sudirman Tower Lt. 5, Jl. Jend. Sudirman Kav. 21, Jakarta Selatan',
                'phone'        => '021-5556789',
                'manager_name' => 'Budi Santoso',
                'is_active'    => true,
            ],
            [
                'name'         => 'Kelapa Gading Gym Center',
                'address'      => 'Ruko Gading Indah Blok A No. 12, Kelapa Gading, Jakarta Utara',
                'phone'        => '021-4449876',
                'manager_name' => 'Santi Wijaya',
                'is_active'    => true,
            ],
            [
                'name'         => 'Kuningan Health & Fitness',
                'address'      => 'Kuningan Walk Lt. 2, Jl. Rasuna Said, Jakarta Selatan',
                'phone'        => '021-3334567',
                'manager_name' => 'Hendry Gunawan',
                'is_active'    => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
