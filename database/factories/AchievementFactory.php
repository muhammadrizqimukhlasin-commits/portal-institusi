<?php

namespace Database\Factories;

use App\Models\Achievement;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Achievement>
 */
class AchievementFactory extends Factory
{
    protected $model = Achievement::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'study_program_id' => StudyProgram::factory(),
            'student_name' => fake()->name().' & Tim',
            'competition_name' => fake()->randomElement([
                'Kontes Robot Indonesia',
                'KMIPN Keamanan Siber',
                'Kontes Jembatan Indonesia',
                'ASEAN Skills Competition',
                'Lomba Inovasi Bisnis Digital',
            ]),
            'level' => fake()->randomElement(['Regional', 'Nasional', 'Internasional']),
            'award' => fake()->randomElement(['Juara 1', 'Juara 2', 'Medali Emas', 'Medali Perak', 'Best Innovation Award']),
            'year' => fake()->numberBetween((int) now()->subYears(5)->format('Y'), (int) now()->format('Y')),
            'certificate_path' => null,
        ];
    }
}
