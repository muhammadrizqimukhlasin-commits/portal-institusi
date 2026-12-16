<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $level = fake()->randomElement(['D3', 'D4']);
        $name = $level.' '.fake()->randomElement([
            'Teknik Informatika',
            'Teknik Sipil',
            'Teknik Mesin',
            'Teknik Listrik',
            'Akuntansi',
            'Bisnis Digital',
            'Administrasi Bisnis',
        ]);

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'name' => $name,
            'department' => fake()->randomElement([
                'Jurusan Teknik Elektro',
                'Jurusan Teknik Sipil & Kebumian',
                'Jurusan Teknik Mesin',
                'Jurusan Akuntansi',
                'Jurusan Administrasi Bisnis',
            ]),
            'level' => $level,
            'degree' => $level === 'D4' ? 'S.Tr.T' : 'A.Md.T',
            'duration' => $level === 'D4' ? '8 Semester' : '6 Semester',
            'accreditation' => fake()->randomElement(['Akreditasi Unggul', 'Akreditasi Baik Sekali', 'Akreditasi Baik']),
            'description' => fake()->paragraph(2),
            'icon' => fake()->randomElement(['terminal', 'engineering', 'account_balance', 'precision_manufacturing', 'storefront', 'bolt']),
            'is_active' => true,
        ];
    }
}
