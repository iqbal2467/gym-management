<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\CheckIn;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPackage;
use App\Models\MemberNote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (!$branch) {
            return;
        }

        $user = User::first();
        $creatorId = $user ? $user->id : null;

        $membersData = [
            [
                'name'          => 'Rian Wijaya',
                'email'         => 'rian.wijaya@gmail.com',
                'phone'         => '081234567890',
                'gender'        => 'laki-laki',
                'date_of_birth' => '1995-04-12',
                'joined_at'     => '2026-01-10',
                'status'        => 'aktif',
            ],
            [
                'name'          => 'Jessica Amanda',
                'email'         => 'jessica.manda@gmail.com',
                'phone'         => '082345678901',
                'gender'        => 'perempuan',
                'date_of_birth' => '1998-09-22',
                'joined_at'     => '2026-02-15',
                'status'        => 'aktif',
            ],
            [
                'name'          => 'Farhan Ramadhan',
                'email'         => 'farhan.rama@gmail.com',
                'phone'         => '085678901234',
                'gender'        => 'laki-laki',
                'date_of_birth' => '1992-11-05',
                'joined_at'     => '2026-03-01',
                'status'        => 'nonaktif',
            ],
            [
                'name'          => 'Siti Lestari',
                'email'         => 'siti.lestari@gmail.com',
                'phone'         => '087789012345',
                'gender'        => 'perempuan',
                'date_of_birth' => '1990-07-30',
                'joined_at'     => '2026-04-20',
                'status'        => 'aktif',
            ],
            [
                'name'          => 'Donny Pratama',
                'email'         => 'donny.pratama@gmail.com',
                'phone'         => '081390123456',
                'gender'        => 'laki-laki',
                'date_of_birth' => '1997-02-18',
                'joined_at'     => '2026-05-05',
                'status'        => 'pending',
            ],
        ];

        $packages = MembershipPackage::all();

        foreach ($membersData as $i => $data) {
            $nextId = $i + 1;
            $memberCode = 'MEM-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

            $member = Member::create([
                'member_code'   => $memberCode,
                'name'          => $data['name'],
                'email'         => $data['email'],
                'phone'         => $data['phone'],
                'gender'        => $data['gender'],
                'date_of_birth' => $data['date_of_birth'],
                'joined_at'     => $data['joined_at'],
                'qr_code'       => $memberCode,
                'status'        => $data['status'],
                'branch_id'     => $branch->id,
                'created_by'    => $creatorId,
            ]);

            // Tambahkan data membership dummy jika ada paket tersedia
            if ($packages->isNotEmpty() && $data['status'] !== 'pending') {
                $pkg = $packages->random();
                $startDate = Carbon::parse($data['joined_at']);
                $endDate = (clone $startDate)->addDays($pkg->duration_days);
                $status = $endDate->isPast() ? 'expired' : 'aktif';

                MemberMembership::create([
                    'member_id'             => $member->id,
                    'membership_package_id' => $pkg->id,
                    'start_date'            => $startDate->format('Y-m-d'),
                    'end_date'              => $endDate->format('Y-m-d'),
                    'status'                => $status,
                ]);
            }

            // Tambahkan beberapa log check-in dummy
            if ($data['status'] === 'aktif') {
                for ($j = 0; $j < 3; $j++) {
                    $checkInTime = Carbon::now()->subDays($j * 2)->setHour(rand(7, 19))->setMinute(rand(0, 59));
                    $checkOutTime = (clone $checkInTime)->addHours(rand(1, 2));

                    CheckIn::create([
                        'member_id'    => $member->id,
                        'branch_id'    => $branch->id,
                        'check_in_at'  => $checkInTime,
                        'check_out_at' => $checkOutTime,
                        'method'       => 'qr_code',
                        'processed_by' => $creatorId,
                    ]);
                }
            }

            // Tambahkan catatan dummy
            MemberNote::create([
                'member_id'  => $member->id,
                'created_by' => $creatorId,
                'note'       => 'Member memiliki target penurunan berat badan 5kg dalam 2 bulan pertama.',
            ]);
        }
    }
}
