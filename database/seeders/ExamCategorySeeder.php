<?php

namespace Database\Seeders;

use App\Models\ExamCategory;
use Illuminate\Database\Seeder;

class ExamCategorySeeder extends Seeder
{
    /**
     * Seed the default SKD exam categories and their passing grades.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'TWK',
                'name' => 'Tes Wawasan Kebangsaan',
                'description' => 'Mengukur penguasaan nasionalisme, integritas, bela negara, pilar negara, dan bahasa negara.',
                'passing_grade' => 65,
                'max_score' => 150,
                'question_count' => 30,
                'sort_order' => 1,
            ],
            [
                'code' => 'TIU',
                'name' => 'Tes Intelegensia Umum',
                'description' => 'Mengukur kemampuan verbal, numerik, dan figural untuk penalaran kandidat.',
                'passing_grade' => 80,
                'max_score' => 175,
                'question_count' => 35,
                'sort_order' => 2,
            ],
            [
                'code' => 'TKP',
                'name' => 'Tes Karakteristik Pribadi',
                'description' => 'Mengukur pelayanan publik, jejaring kerja, sosial budaya, teknologi informasi, dan profesionalisme.',
                'passing_grade' => 166,
                'max_score' => 225,
                'question_count' => 45,
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            ExamCategory::query()->updateOrCreate(
                ['code' => $category['code']],
                [...$category, 'is_active' => true],
            );
        }
    }
}
