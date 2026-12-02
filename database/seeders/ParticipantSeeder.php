<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Participant;
use Illuminate\Database\Seeder;

class ParticipantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Participant::query()->exists()) {
            return;
        }

        $goldPackage = Package::query()->where('slug', 'gold')->first();
        $silverPackage = Package::query()->where('slug', 'silver')->first();
        $bronzePackage = Package::query()->where('slug', 'bronze')->first();

        $participants = [
            [
                'nik' => '3174123400000002',
                'name' => 'Muhammad Rizky',
                'email' => 'rizky.casn25@gmail.com',
                'phone' => '081234560001',
                'package_id' => $goldPackage?->id,
                'tier' => 'gold',
                'active_until' => '2024-12-31',
                'target_agency' => 'Kemenkumham RI',
                'target_position' => 'Analis Keimigrasian Ahli Pertama',
                'twk_score' => 95,
                'tiu_score' => 145,
                'tkp_score' => 196,
                'tryout_count' => 14,
                'status' => 'active',
            ],
            [
                'nik' => '3372123400000018',
                'name' => 'Bagus Tri Wicaksono',
                'email' => 'bagus.tw@alumni.ac.id',
                'phone' => '081234560002',
                'package_id' => $goldPackage?->id,
                'tier' => 'gold',
                'active_until' => '2025-01-15',
                'target_agency' => 'Kejaksaan Republik Indonesia',
                'target_position' => 'Ahli Pertama - Jaksa',
                'twk_score' => 110,
                'tiu_score' => 155,
                'tkp_score' => 190,
                'tryout_count' => 19,
                'status' => 'active',
            ],
            [
                'nik' => '3578123400000044',
                'name' => 'Dita Anggraini',
                'email' => 'dita.ang@persiapan.id',
                'phone' => '081234560003',
                'package_id' => $goldPackage?->id,
                'tier' => 'gold',
                'active_until' => '2025-02-28',
                'target_agency' => 'Badan Pemeriksa Keuangan (BPK)',
                'target_position' => 'Pemeriksa Ahli Pertama',
                'twk_score' => 120,
                'tiu_score' => 150,
                'tkp_score' => 198,
                'tryout_count' => 22,
                'status' => 'active',
            ],
            [
                'nik' => '3171123400000071',
                'name' => 'Salsabila Syahrir',
                'email' => 'salsa.syahrir@outlook.com',
                'phone' => '081234560004',
                'package_id' => $silverPackage?->id,
                'tier' => 'silver',
                'active_until' => '2024-11-10',
                'target_agency' => 'Pemprov DKI Jakarta',
                'target_position' => 'Perencana Ahli Pertama',
                'twk_score' => 105,
                'tiu_score' => 145,
                'tkp_score' => 162,
                'tryout_count' => 8,
                'status' => 'active',
            ],
            [
                'nik' => '3204123400000089',
                'name' => 'Dedi Permana',
                'email' => 'dpermana@gmail.com',
                'phone' => '081234560005',
                'package_id' => $bronzePackage?->id,
                'tier' => 'bronze',
                'active_until' => '2024-10-30',
                'target_agency' => 'Kejaksaan Agung RI',
                'target_position' => 'Pengelola Penanganan Perkara',
                'twk_score' => 80,
                'tiu_score' => 135,
                'tkp_score' => 180,
                'tryout_count' => 5,
                'status' => 'active',
            ],
        ];

        foreach ($participants as $participant) {
            Participant::query()->create($participant);
        }
    }
}
