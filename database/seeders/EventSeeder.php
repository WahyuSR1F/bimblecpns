<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Event::query()->exists()) {
            return;
        }

        $events = [
            [
                'title' => 'Tryout Akbar SKD CPNS Nasional Vol. 5',
                'slug' => 'tryout-akbar-skd-cpns-nasional-vol-5',
                'category' => 'skd_cpns',
                'access' => 'free',
                'status' => 'live',
                'batch' => 'Vol. 5',
                'description' => 'Mengacu kisi-kisi BKN 2024 dengan standar 2025 (TWK 30, TIU 35, TKP 45) dan nilai ambang batas 311.',
                'prize' => 'Beasiswa Rp 15 Juta + VIP',
                'starts_at' => now()->setTime(8, 0),
                'ends_at' => now()->setTime(22, 0),
                'registration_deadline' => now(),
                'quota' => 5000,
                'participants_count' => 3420,
                'highest_score' => 468,
                'question_count' => 110,
                'duration_minutes' => 100,
                'auto_proctoring' => true,
            ],
            [
                'title' => 'Super Tryout Kedinasan IPDN, STIS & STAN 2025',
                'slug' => 'super-tryout-kedinasan-ipdn-stis-stan-2025',
                'category' => 'skd_kedinasan',
                'access' => 'gold',
                'status' => 'upcoming',
                'batch' => 'Batch 1',
                'description' => 'Simulasi terpadu instansi ikatan dinas RI, paket kedinasan khusus, passing grade matematika STIS & TKP IPDN.',
                'prize' => 'Medali & Voucher Bimbel',
                'starts_at' => now()->addDays(3)->setTime(9, 0),
                'ends_at' => now()->addDays(3)->setTime(12, 0),
                'registration_deadline' => now()->addDays(2),
                'quota' => 3000,
                'participants_count' => 2180,
                'highest_score' => 452,
                'question_count' => 110,
                'duration_minutes' => 100,
                'auto_proctoring' => true,
            ],
            [
                'title' => 'Simulasi Akbar CAT Formasi Kemenkumham & Kejaksaan',
                'slug' => 'simulasi-akbar-cat-formasi-kemenkumham-kejaksaan',
                'category' => 'skd_cpns',
                'access' => 'vip',
                'status' => 'upcoming',
                'batch' => 'Batch 2',
                'description' => 'Soal terarah Penjaga Tahanan & Calon Jaksa, paket SKD Kemenkumham, analisis formasi kuota per kanwil.',
                'prize' => 'Plakat & Rekomendasi',
                'starts_at' => now()->addDays(12)->setTime(8, 0),
                'ends_at' => now()->addDays(12)->setTime(11, 0),
                'registration_deadline' => now()->addDays(10),
                'quota' => 2500,
                'participants_count' => 1450,
                'highest_score' => 441,
                'question_count' => 110,
                'duration_minutes' => 100,
                'auto_proctoring' => false,
            ],
            [
                'title' => 'Tryout Akbar SKD CPNS Nasional Vol. 4',
                'slug' => 'tryout-akbar-skd-cpns-nasional-vol-4',
                'category' => 'skd_cpns',
                'access' => 'free',
                'status' => 'finished',
                'batch' => 'Vol. 4',
                'description' => 'Hasil final telah dikunci. Seluruh sertifikat skor dan e-ranking nasional resmi telah didistribusikan ke akun peserta.',
                'prize' => 'Sertifikat Digital',
                'starts_at' => now()->subDays(45)->setTime(8, 0),
                'ends_at' => now()->subDays(45)->setTime(22, 0),
                'registration_deadline' => now()->subDays(46),
                'quota' => 5000,
                'participants_count' => 4890,
                'highest_score' => 489,
                'question_count' => 110,
                'duration_minutes' => 100,
                'auto_proctoring' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::query()->create($event);
        }
    }
}
