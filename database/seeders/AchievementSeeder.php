<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'study_program_slug' => 'd4-teknik-informatika',
                'student_name' => 'Ahmad Fauzan & Tim',
                'competition_name' => 'KMIPN VI — Keamanan Siber',
                'level' => 'Nasional',
                'award' => 'Juara 1',
                'year' => 2026,
            ],
            [
                'study_program_slug' => 'd3-teknik-sipil',
                'student_name' => 'Siti Rahmawati & Tim',
                'competition_name' => 'Kontes Jembatan Indonesia',
                'level' => 'Nasional',
                'award' => 'Medali Emas',
                'year' => 2026,
            ],
            [
                'study_program_slug' => 'd3-teknik-listrik',
                'student_name' => 'Muhammad Rizky',
                'competition_name' => 'ASEAN Skills Competition',
                'level' => 'Internasional',
                'award' => 'Best Innovation Award',
                'year' => 2026,
            ],
        ];

        foreach ($achievements as $achievement) {
            $programId = StudyProgram::query()
                ->where('slug', $achievement['study_program_slug'])
                ->value('id');

            Achievement::updateOrCreate(
                [
                    'student_name' => $achievement['student_name'],
                    'competition_name' => $achievement['competition_name'],
                    'year' => $achievement['year'],
                ],
                [
                    'study_program_id' => $programId,
                    'level' => $achievement['level'],
                    'award' => $achievement['award'],
                    'certificate_path' => null,
                ]
            );
        }
    }
}
